<?php

namespace domain\Services\ShopifyService;

use App\Services\{ShopifySyncService, ShopifyPaginationService};
use App\Models\ShopifySyncSetting;
use domain\Facades\ShopifyFacade\ShopifyOrderFacade;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifyReadinessService
{
    public function __construct(private ShopifySyncService $sync, private ShopifyPaginationService $pagination)
    {
    }

    public function catalogSnapshot(bool $fresh = true): array
    {
        $sync = $this->sync;
        $pagination = $this->pagination;
            $matches = $sync->matches()->get()->keyBy('product_gid');
            $localIds = \App\Models\SubProduct::where('active',1)->whereIn('id',$matches->pluck('sub_product_id'))->pluck('id')->flip();
            $channelEntries = \App\Models\SalesChannelSubProduct::where('sales_channel_id',2)->where('is_active',1)->whereNotNull('inventory_type_id')->whereHas('salesChannel',fn ($query)=>$query->where('is_active',1))->whereHas('inventoryType',fn ($query)=>$query->where('is_active',1))->whereIn('sub_product_id',$matches->pluck('sub_product_id'))->get();
            $channelIds = $channelEntries->pluck('sub_product_id')->unique()->flip();
            $channelInventoryPairs = $channelEntries
                ->filter(fn ($entry) => $entry->inventory_type_id !== null)
                ->map(fn ($entry) => $entry->sub_product_id.'|'.(int)$entry->inventory_type_id)
                ->flip();
            $validMatches = $matches->filter(fn ($match) => (int)$match->sales_channel_id===2
                && $localIds->has($match->sub_product_id)
                && ($match->default_inventory_type_id
                    ? $channelInventoryPairs->has($match->sub_product_id.'|'.(int)$match->default_inventory_type_id)
                    : $channelIds->has($match->sub_product_id)));
            $saved = DB::table('shopify_stock_matches')->whereIn('product_match_id',$matches->pluck('id'))->get()
                ->keyBy(fn ($row) => $row->variant_gid.'|'.$row->location_gid);
            $products = $pagination->records(['products','status:active'],fn ($cursor) => $sync->api->listing('products',$cursor,'status:active',100),!$fresh)
                ->filter(fn ($product) => $product['status']==='ACTIVE');
            $pendingProducts = $products->reject(fn ($product) => $validMatches->has($product['id']))->values();
            $pendingStock = collect();
            $unsyncedStockCount = 0;
            $blockedStock = collect();
            $comparison = collect();
            $localStocks = \App\Models\MasterStock::whereIn('sub_product_id',$matches->pluck('sub_product_id'))->get()->groupBy(fn ($stock) => hash('sha256',implode('|',[$stock->sub_product_id,$stock->inventory_type_id,$stock->size_id,$stock->color_master_id??'null'])));
            $locations = $sync->locations();
            if (!$locations) throw new \RuntimeException('No active Shopify locations available for verification.');
            foreach ($locations as $location) {
                $variants = $pagination->records(['location-variants',$location['id'],null,'',''],fn ($cursor) => $sync->variants($location['id'],null,$cursor,'','',100),!$fresh);
                foreach ($variants as $variant) {
                    $qty = $variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity'] ?? null;
                    if (!$sync->activeStock($variant)) continue;
                    $mapping = $saved->get($variant['id'].'|'.$location['id']);
                    $stockRows = $mapping ? $localStocks->get($mapping->target_key,collect()) : collect();
                    $validMatch = $validMatches->get($variant['product']['id']);
                    $localQty = $stockRows->count()===1 && (bool)$stockRows->first()->is_active ? (int)$stockRows->first()->stock_qty : null;
                    $mapped = $mapping && $validMatch && (int)$mapping->product_match_id===(int)$validMatch->id && $channelInventoryPairs->has($validMatch->sub_product_id.'|'.(int)$mapping->inventory_type_id) && $mapping->target_key===hash('sha256',implode('|',[$validMatch->sub_product_id,$mapping->inventory_type_id,$mapping->size_id,$mapping->color_master_id??'null'])) && $stockRows->count()===1 && (bool)$stockRows->first()->is_active && is_int($qty) && $qty>=0;
                    $comparison->push(['id'=>$variant['id'],'product'=>$variant['product'],'title'=>$variant['title'],'options'=>$variant['selectedOptions']??[],'qty'=>$qty,'local'=>$localQty,'location'=>$location,'mapping'=>$mapping,'mapped'=>(bool)$mapped]);
                    if ($stockRows->count()===1 && !(bool)$stockRows->first()->is_active) {
                        $blockedStock->push(['id'=>$variant['id'],'product'=>$variant['product'],'title'=>$variant['title'],'qty'=>$qty,'location'=>$location,'issue'=>'Local stock inactive']);
                        continue;
                    }
                    if (!$mapped) $unsyncedStockCount++;
                    if ($mapped && $localQty===$qty && empty($mapping->manual_sync_plan)) continue;
                    $issue = !empty($mapping->manual_sync_plan) ? 'Manual request pending' : (is_int($qty) && $qty<0 ? 'Negative Shopify stock — correct in Shopify' : (!$mapping ? 'Stock mapping required' : ($stockRows->count()!==1 ? 'Local stock missing or duplicated' : (!(bool)$stockRows->first()->is_active ? 'Local stock inactive' : (!$validMatch || !$channelInventoryPairs->has($validMatch->sub_product_id.'|'.(int)$mapping->inventory_type_id) ? 'Sales channel assignment required for this inventory type' : 'Stock or mapping mismatch')))));
                    $pendingStock->push(['id'=>$variant['id'],'product'=>$variant['product'],'title'=>$variant['title'],'qty'=>$qty,'location'=>$location,'issue'=>$issue,'local'=>$localQty]);
                }
            }
        $counts = ['products'=>$pendingProducts->count(),'inventory'=>$pendingStock->count(),'blocked_inventory'=>$blockedStock->count(),'unsynced_inventory'=>$unsyncedStockCount];
        \Illuminate\Support\Facades\Cache::put($this->countKey(),$counts,now()->addMinutes(10));
        return compact('counts','pendingProducts','pendingStock','comparison','blockedStock');
    }

    public function countKey(): string
    {
        return 'shopify.pending.active.v5.'.hash('sha256',$this->sync->api->store());
    }

    public function pendingCounts(): array
    {
        $cache = \Illuminate\Support\Facades\Cache::get($this->countKey());
        if (is_array($cache)) return $cache;
        return $this->catalogSnapshot(false)['counts'];
    }

    public function invalidateCounts(): void
    {
        \Illuminate\Support\Facades\Cache::forget($this->countKey());
    }

    public function snapshot(): array
    {
        $catalog = $this->catalogSnapshot();
        $setting = $this->setting();
        $links = ShopifyOrderFacade::imported()->get();
        $existingOrders = \App\Models\Order::whereIn('id',$links->pluck('order_id'))->where('sales_channel_id',2)->pluck('id')->flip();
        $imported = $links->filter(fn ($link) => $existingOrders->has($link->order_id));
        $pendingOrders = $this->pendingOrders(false,$imported);
        $counts = $catalog['counts'] + ['orders'=>$pendingOrders->count(),
            'synced_orders'=>$imported->where('automatic',true)->count()];
        $channelActive = \App\Models\SalesChannel::where('is_active',1)->whereKey(2)->exists();
        $complete = $channelActive && $counts['orders']===0 && $counts['products']===0 && $counts['inventory']===0 && $catalog['blockedStock']->isEmpty();
        return array_merge($catalog, compact('counts','pendingOrders','complete','channelActive'));
    }

    public function pendingOrders(bool $includePaused=false, $imported=null)
    {
        $setting = $this->setting();
        if ($imported === null) {
            $links = ShopifyOrderFacade::imported()->get();
            $existing = \App\Models\Order::whereIn('id',$links->pluck('order_id'))->where('sales_channel_id',2)->pluck('id')->flip();
            $imported = $links->filter(fn ($link)=>$existing->has($link->order_id));
        }
        $pendingOrders = collect();
        // Initial stock represents the balance at activation, not a historical sales ledger.
        // Never read or import pre-activation POS orders as part of initial setup.
        if ($setting?->automatic_sync || ($includePaused && $setting?->enabled_at)) {
            if (!$setting->enabled_at) throw new RuntimeException('Missing automatic synchronization activation time.');
            $cutoff = $setting->enabled_at->copy()->utc();
            $query = 'source_name:pos AND created_at:>="'.$cutoff->format('Y-m-d\TH:i:s\Z').'"';
            $orders = $this->pagination->records(['auto-pos-orders',$query],
                fn ($cursor) => $this->sync->api->listing('orders',$cursor,$query,100),false)
                ->filter(fn ($order) => ($order['sourceName']??null)==='pos'
                    && \Carbon\Carbon::parse($order['createdAt'])->gte($cutoff));
            $known = $imported->pluck('order_gid')->flip();
            $pendingOrders = $orders->reject(fn ($order) => $known->has($order['id']))->values();
        }
        return $pendingOrders;
    }

    public function setting(): ?ShopifySyncSetting
    {
        return ShopifySyncSetting::where('store',$this->sync->api->store())->first();
    }

    public function setAutomatic(bool $enabled): void
    {
        $lock = \Illuminate\Support\Facades\Cache::lock('shopify.auto.'.hash('sha256',$this->sync->api->store()),7200);
        if (!$lock->get()) throw new RuntimeException('Synchronization is currently processing. Try again after this cycle.');
        try {
            $this->saveAutomatic($enabled);
        } finally {
            $lock->release();
        }
    }

    private function saveAutomatic(bool $enabled): void
    {
        if ($enabled && $this->setting()?->automatic_sync) return;
        // Preserve the activation baseline through manual mapping/review pauses.
        $previous = $this->setting();
        $activation = $previous?->enabled_at ?? ($enabled ? now()->startOfSecond() : null);
        $logStart = $previous?->log_start_id ?? ($enabled ? (int)\App\Models\InventoryTransactionLog::max('id') : null);

        DB::transaction(function () use ($enabled,$activation,$logStart) {
            ShopifySyncSetting::updateOrCreate(['store'=>$this->sync->api->store()],[
                'automatic_sync'=>$enabled,
                'updated_by'=>auth()->id(),
                'enabled_at'=>$activation,
                'log_start_id'=>$logStart,
            ]);
            $this->sync->activity('automatic_sync_setting',$enabled?'Automatic synchronization enabled':'Automatic synchronization disabled',['enabled'=>$enabled,'sales_channel_id'=>2]);
        });
    }
}
