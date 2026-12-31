<?php
namespace App\Services;

use App\Models\{SubProduct, SalesChannel, SalesChannelSubProduct, MasterStock, InventoryType, Size, ColorMaster};
use domain\Facades\InventoryFacade\{InventoryStockFacade, InventoryNoteFacade};
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifySyncService
{
    public function __construct(public ShopifyService $api) {}

    public function matches()
    {
        return DB::table('shopify_product_matches')->where('store', $this->api->store());
    }

    public static function channelPairKey(int $channel, int $subProduct, int $inventoryType): string
    {
        return $channel.'|'.$subProduct.'|'.$inventoryType;
    }

    public function activeChannelPairs($matches)
    {
        return SalesChannelSubProduct::whereIn('sales_channel_id', $matches->pluck('sales_channel_id')->filter()->unique())
            ->whereIn('sub_product_id', $matches->pluck('sub_product_id')->unique())
            ->whereNotNull('inventory_type_id')->where('is_active', 1)
            ->whereHas('salesChannel', fn ($query) => $query->where('is_active', 1))
            ->whereHas('inventoryType', fn ($query) => $query->where('is_active', 1))
            ->get()->keyBy(fn ($link) => self::channelPairKey($link->sales_channel_id, $link->sub_product_id, $link->inventory_type_id));
    }

    public function hasActiveChannel($match, int $inventoryType): bool
    {
        return $match && $match->sales_channel_id && $inventoryType > 0
            && $this->activeChannelPairs(collect([$match]))->has(self::channelPairKey($match->sales_channel_id, $match->sub_product_id, $inventoryType));
    }

    public function locations(): array
    {
        $all = []; $after = null;
        do {
            $page = $this->api->query('query($after:String){ locations(first:100,after:$after){ nodes{id name isActive} pageInfo{hasNextPage endCursor} } }', ['after'=>$after])['locations'];
            $all = array_merge($all,$page['nodes']);
            $after = $page['pageInfo']['endCursor'];
        } while ($page['pageInfo']['hasNextPage']);
        return array_values(array_filter($all, fn ($location) => $location['isActive'] === true));
    }

    public function product(string $id): array
    {
        return $this->api->query('query($id:ID!){product(id:$id){id title description status featuredImage{url} priceRangeV2{minVariantPrice{amount currencyCode}}}}',['id'=>$id])['product'] ?? throw new RuntimeException('Product not found.');
    }

    public function variants(string $location, ?string $product, ?string $cursor, string $search='', string $status='', int $first=25): array
    {
        // Do not depend on Shopify's location search index for zero-stock variants.
        // The actual inventoryLevel(locationId:) determines location membership.
        $terms = [];
        if ($product) $terms[] = 'product_id:'.basename($product);
        $terms[] = 'product_status:active';
        if ($search !== '') $terms[] = '"'.addcslashes($search,'"\\').'"';
        return $this->api->query('query($location:ID!,$after:String,$q:String,$first:Int!){productVariants(first:$first,after:$after,query:$q){nodes{id title sku price selectedOptions{name value} product{id title status featuredImage{url} priceRangeV2{minVariantPrice{amount currencyCode}}} inventoryItem{tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity name}}}} pageInfo{hasNextPage endCursor}}}', ['location'=>$location,'after'=>$cursor,'q'=>implode(' AND ',$terms),'first'=>$first])['productVariants'];
    }

    public function activeStock(array $variant): bool
    {
        return ($variant['product']['status'] ?? null) === 'ACTIVE'
            && ($variant['inventoryItem']['tracked'] ?? false)
            && ($variant['inventoryItem']['inventoryLevel'] ?? null) !== null;
    }

    /**
     * Compute import completion across every active, tracked variant at the
     * requested locations, not just variants visible on the current page.
     */
    public function completion(array $productIds, $matches, array $locations, ShopifyPaginationService $pagination, $channelPairs = null): array
    {
        $result = array_fill_keys($productIds, 'Not synced');
        $mapped = $matches->only($productIds)->filter(fn ($match) => $match->sales_channel_id);

        if ($mapped->isEmpty()) {
            return $result;
        }

        $channelPairs = $channelPairs ?? $this->activeChannelPairs($mapped);
        $imports = DB::table('shopify_stock_matches')
            ->whereIn('product_match_id', $mapped->pluck('id'))
            ->get()
            ->keyBy(fn ($row) => $row->product_match_id.'|'.$row->variant_gid.'|'.$row->location_gid);

        $localStocks = MasterStock::whereIn('sub_product_id', $mapped->pluck('sub_product_id'))->get()
            ->groupBy(fn ($stock) => hash('sha256', implode('|', [$stock->sub_product_id, $stock->inventory_type_id, $stock->size_id, $stock->color_master_id ?? 'null'])));
        $done = [];
        $pending = [];

        foreach ($locations as $location) {
            $locationId = $location['id'];
            $variants = $pagination->records(['location-variants', $locationId, null, '', ''],
                fn ($cursor) => $this->variants($locationId, null, $cursor, '', '', 100), false);

            foreach ($variants as $variant) {
                if (!$this->activeStock($variant)) continue;
                $id = $variant['product']['id'];
                $match = $mapped->get($id);
                if (!$match) {
                    continue;
                }

                $key = $match->id.'|'.$variant['id'].'|'.$locationId;
                $qty = $variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity'] ?? null;
                $mapping = $imports->get($key);
                $rows = $mapping ? $localStocks->get($mapping->target_key, collect()) : collect();
                if ($mapping && $channelPairs->has(self::channelPairKey($match->sales_channel_id, $match->sub_product_id, $mapping->inventory_type_id))
                    && $mapping->target_key === hash('sha256', implode('|', [$match->sub_product_id, $mapping->inventory_type_id, $mapping->size_id, $mapping->color_master_id ?? 'null']))
                    && empty($mapping->manual_sync_plan) && $rows->count() === 1 && (bool)$rows->first()->is_active
                    && is_int($qty) && $qty >= 0 && (int)$rows->first()->stock_qty === $qty) {
                    $done[$id] = ($done[$id] ?? 0) + 1;
                } else {
                    $pending[$id] = ($pending[$id] ?? 0) + 1;
                }
            }
        }

        foreach ($mapped as $id => $match) {
            $result[$id] = ($done[$id] ?? 0) > 0 && ($pending[$id] ?? 0) === 0
                ? 'Synced' : (($done[$id] ?? 0) > 0 ? 'Partially synced' : 'Not synced');
        }

        return $result;
    }

    public function activity(string $action, string $description, array $details=[]): void
    {
        DB::table('shopify_sync_activities')->insert(['store'=>$this->api->store(),'action'=>$action,'user_id'=>auth()->id(),'description'=>$description,'details'=>json_encode($details,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]);
    }

    public function matchProduct(string $gid, int $sub): void
    {
        $product=$this->product($gid);
        if ($product['status'] !== 'ACTIVE') throw new RuntimeException('Only active Shopify products can be matched.');
        $local=SubProduct::where('active',1)->findOrFail($sub);
        DB::transaction(function() use($gid,$sub,$product,$local){
            $key=hash('sha256',$this->api->store().'|'.$gid);
            $old=$this->matches()->where('source_key',$key)->lockForUpdate()->first();
            if ($old && (int)$old->sub_product_id !== $sub && ($old->sales_channel_id || DB::table('shopify_stock_matches')->where('product_match_id',$old->id)->exists())) {
                throw new RuntimeException('This product already has channel or stock mappings. Remapping requires administrator review.');
            }
            DB::table('shopify_product_matches')->updateOrInsert(['source_key'=>$key],['store'=>$this->api->store(),'product_gid'=>$gid,'sub_product_id'=>$sub,'updated_at'=>now(),'created_at'=>$old->created_at ?? now()]);
            $this->activity('product_match','Matched '.$product['title'].' to '.$local->product_name,['product'=>$gid,'sub_product_id'=>$sub]);
        });
    }

    public function channel(string $gid,int $channel,?int $inventoryType=null): void
    {
        DB::transaction(function() use($gid,$channel,$inventoryType){
            $match=$this->matches()->where('product_gid',$gid)->lockForUpdate()->first();
            if (!$match) throw new RuntimeException('Match a local product first.');
            SalesChannel::where('is_active',1)->whereKey($channel)->lockForUpdate()->firstOrFail();
            SubProduct::where('active',1)->findOrFail($match->sub_product_id);
            $resolvedInventoryType = $inventoryType ?? ($match->default_inventory_type_id ? (int)$match->default_inventory_type_id : null);
            if (!$resolvedInventoryType) throw new RuntimeException('Select an inventory type before saving the sales channel.');
            InventoryType::where('is_active',1)->findOrFail($resolvedInventoryType);
            $linkQuery=SalesChannelSubProduct::withTrashed()
                ->where('sales_channel_id',$channel)
                ->where('sub_product_id',$match->sub_product_id);
            $linkQuery->where('inventory_type_id',$resolvedInventoryType);
            $link=$linkQuery->lockForUpdate()->first();
            if ($link) {
                abort_unless(auth()->user()->can('edit sales channel sub product'),403);
                if ($link->trashed()) $link->restore();
                $link->update(['is_active'=>1,'inventory_type_id'=>$resolvedInventoryType]);
            } else {
                abort_unless(auth()->user()->can('create sales channel sub product'),403);
                SalesChannelSubProduct::create([
                    'sales_channel_id'=>$channel,
                    'sub_product_id'=>$match->sub_product_id,
                    'inventory_type_id'=>$resolvedInventoryType,
                    'is_active'=>1,
                ]);
            }
            DB::table('shopify_product_matches')->where('id',$match->id)->update(['sales_channel_id'=>$channel,'updated_at'=>now()]);
            $this->activity('channel_sync','Sales channel product synchronized',['product'=>$gid,'sales_channel_id'=>$channel,'sub_product_id'=>$match->sub_product_id,'inventory_type_id'=>$resolvedInventoryType]);
        });
    }

    public function saveDefaults(string $gid, ?int $type, ?int $color): void
    {
        if ($type !== null) InventoryType::where('is_active',1)->findOrFail($type);
        if ($color !== null) ColorMaster::findOrFail($color);
        $match = $this->matches()->where('product_gid',$gid)->first();
        if (!$match) throw new RuntimeException('Match the product first.');
        $this->matches()->where('id',$match->id)->update([
            'default_inventory_type_id'=>$type,'default_color_master_id'=>$color,'updated_at'=>now(),
        ]);
        $this->activity('product_defaults','Product stock defaults saved',['product'=>$gid,'inventory_type_id'=>$type,'color_master_id'=>$color]);
    }

    public function sync(array $rows,string $location,string $direction='shopify_to_encore'): int
    {
        if (!in_array($direction,['shopify_to_encore','encore_to_shopify'],true)) throw new RuntimeException('Choose a synchronization direction.');
        $lock = \Illuminate\Support\Facades\Cache::lock('shopify.auto.'.hash('sha256',$this->api->store()),7200);
        if (!$lock->get()) throw new RuntimeException('Automatic synchronization is running; try again shortly.');
        $completed = 0;
        try {
            // Never overwrite quantities associated with unresolved Shopify POS sales.
            $orders = app(\domain\Services\ShopifyService\ShopifyReadinessService::class)->pendingOrders(true);
            $blocked = [];
            foreach ($orders as $order) $blocked[] = app(\domain\Services\ShopifyService\ShopifyOrderService::class)->fetch($order['id']);
            foreach ($rows as $row) {
                $variant = $this->api->query('query($id:ID!,$location:ID!){productVariant(id:$id){id product{id status} inventoryItem{id tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity}}}}}',['id'=>$row['variant'],'location'=>$location])['productVariant']??null;
                $this->syncOne($row,$variant,$location,$direction,$blocked);
                $completed++;
            }
            return $completed;
        } catch (\Throwable $e) {
            if ($completed) throw new RuntimeException($completed.' stock record(s) synchronized before processing stopped. Refresh the product and retry remaining rows. '.($e instanceof RuntimeException && !($e instanceof \Illuminate\Database\QueryException)?$e->getMessage():''),0,$e);
            throw $e;
        } finally {
            try { app(\domain\Services\ShopifyService\ShopifyReadinessService::class)->invalidateCounts(); }
            finally { $lock->release(); }
        }
    }

    private function syncOne(array $row, ?array $variant,string $location,string $direction,array $blocked): void
    {
        $qty = $variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??null;
        if (!$variant || !($variant['inventoryItem']['tracked']??false) || !is_int($qty) || $qty<0 || ($variant['product']['status']??null)!=='ACTIVE') {
            throw new RuntimeException('Only active, tracked Shopify stock with a non-negative quantity can be synchronized.');
        }
        $source = hash('sha256',$this->api->store().'|'.$row['variant'].'|'.$location);
        $plan = DB::transaction(function () use ($row,$variant,$location,$direction,$blocked,$qty,$source) {
            $match = $this->matches()->where('product_gid',$variant['product']['id'])->lockForUpdate()->first();
            $type = (int)$row['inventory_type_id']; $size = (int)$row['size_id']; $color = empty($row['color_master_id'])?null:(int)$row['color_master_id'];
            if (!$this->hasActiveChannel($match, $type)) throw new RuntimeException('Save the product’s sales channel for the selected Encore inventory type before synchronizing stock.');
            $sub = (int)$match->sub_product_id;
            SubProduct::where('active',1)->findOrFail($sub);
            InventoryType::where('is_active',1)->findOrFail($type);
            Size::where('active',1)->whereIn('size_type',[1,2])->whereNotIn('id',[17,18,19,20,21,22])->findOrFail($size);
            if ($color!==null) ColorMaster::findOrFail($color);
            $target = hash('sha256',implode('|',[$sub,$type,$size,$color??'null']));
            $saved = DB::table('shopify_stock_matches')->where('source_key',$source)->lockForUpdate()->first();
            if ($saved && ((int)$saved->product_match_id!==(int)$match->id || $saved->target_key!==$target || (int)$saved->inventory_type_id!==$type || (int)$saved->size_id!==$size || ($saved->color_master_id===null?null:(int)$saved->color_master_id)!==$color)) throw new RuntimeException('Existing stock mappings cannot be changed during synchronization.');
            if (DB::table('shopify_stock_matches')->where('target_key',$target)->where('source_key','!=',$source)->exists()) throw new RuntimeException('Another Shopify variant or location already uses this destination.');
            $stocks = MasterStock::where('sub_product_id',$sub)->where('inventory_type_id',$type)->where('size_id',$size)->where('color_master_id',$color)->lockForUpdate()->get();
            if ($stocks->count()>1 || ($stocks->first() && !(bool)$stocks->first()->is_active)) throw new RuntimeException('Inactive or duplicate Encore stock requires review.');
            $stock = $stocks->first();
            $before = (int)($stock->stock_qty??0);
            if ($before<0 || $before>2147483647) throw new RuntimeException('Encore stock is outside the supported range.');
            if ((int)$row['expected_local']!==$before || (int)$row['expected_shopify']!==$qty) throw new RuntimeException('Stock changed; refresh the preview and confirm again.');
            $movements = $saved ? \App\Models\ShopifyAutoMovement::where('store',$this->api->store())->where('stock_match_id',$saved->id)->where('status','!=','completed') : null;
            if ($movements && (clone $movements)->whereNotNull('attempted_at')->exists()) throw new RuntimeException('An uncertain automatic stock request must be resolved in Auto Sync Logs first.');
            $baseline = (int)\App\Models\InventoryTransactionLog::where('sub_product_id',$sub)->where('inventory_type_id',$type)->where('size_id',$size)->where('color_master_id',$color)->max('id');

            // Resume an identical outgoing request after an ambiguous connection failure.
            if ($saved && $saved->manual_sync_plan) {
                $plan = json_decode($saved->manual_sync_plan,true,512,JSON_THROW_ON_ERROR);
                if ($direction!=='encore_to_shopify') throw new RuntimeException('Retry the pending Encore → Shopify request first.');
                if (now()->timestamp-(int)$plan['created']>=20*3600) {
                    // At this point the idempotency key may be expiring. Only acknowledge
                    // a manually verified, already equal balance; never replay the old write.
                    if ($before!==$qty || empty($row['verified'])) throw new RuntimeException('Outgoing request expired. Verify the stock in both systems, make balances equal and select the verified option.');
                    $this->finishMapping($saved->id,$baseline);
                    $this->activity('manual_stock_review','Verified equal stock after an expired manual request.',['variant'=>$row['variant'],'location'=>$location,'quantity'=>$qty]);
                    return null;
                }
                if ($plan['item']!==$variant['inventoryItem']['id'] || $plan['location']!==$location || $plan['variant']!==$row['variant']) throw new RuntimeException('Pending manual request destination changed; review the mapping.');
                return $plan+['mapping'=>$saved->id];
            }

            if (($saved || $direction==='encore_to_shopify') && !\domain\Services\ShopifyService\ShopifyAutoSyncPolicy::eligible([
                'mapped'=>true,'mapping'=>true,'id'=>$row['variant'],'product'=>$variant['product'],'location'=>['id'=>$location],
            ],$blocked)) throw new RuntimeException('A pending Shopify POS order affects this variant/location. Sync that order first.');

            if ($direction==='encore_to_shopify' && !$stock) throw new RuntimeException('Create or match the Encore stock record before sending its quantity to Shopify.');
            DB::table('shopify_stock_matches')->updateOrInsert(['source_key'=>$source],[
                'target_key'=>$target,'product_match_id'=>$match->id,'variant_gid'=>$row['variant'],'location_gid'=>$location,
                'inventory_type_id'=>$type,'size_id'=>$size,'color_master_id'=>$color,'created_at'=>$saved->created_at??now(),'updated_at'=>now(),
            ]);
            $mapping = DB::table('shopify_stock_matches')->where('source_key',$source)->first();
            if ($direction==='encore_to_shopify') {
                if ($before===$qty) {
                    $this->finishMapping($mapping->id,$baseline);
                    $this->activity('stock_sync_to_shopify','Stock already equal: '.$qty,['variant'=>$row['variant'],'location'=>$location]);
                    return null;
                }
                $plan = ['key'=>(string)\Illuminate\Support\Str::uuid(),'created'=>now()->timestamp,'baseline'=>$baseline,
                    'item'=>$variant['inventoryItem']['id'],'location'=>$location,'variant'=>$row['variant'],'before'=>$qty,'after'=>$before];
                DB::table('shopify_stock_matches')->where('id',$mapping->id)->update(['manual_sync_plan'=>json_encode($plan,JSON_THROW_ON_ERROR)]);
                return $plan+['mapping'=>$mapping->id];
            }

            $delta = $qty-$before;
            if (!$stock && !$delta) $stock=InventoryStockFacade::addStock(['inventory_type_id'=>$type,'sub_product_id'=>$sub,'size_id'=>$size,'color_master_id'=>$color,'stock_qty'=>0]);
            if ($delta) {
                $reason='Synced from Shopify manually ('.now()->format('Y-m-d H:i:s').')';
                $payload=['inventory_type_id'=>$type,'sub_product_id'=>$sub,'size_id'=>$size,'color_master_id'=>$color,'quantity'=>$delta,'reason'=>$reason];
                if ($stock) {$stock->stock_qty=$qty;$stock->save();}
                else {$stock=InventoryStockFacade::addStock($payload+['stock_qty'=>$qty]);}
                $adjustment=InventoryStockFacade::addStockAdjustment($payload,$stock);
                InventoryNoteFacade::logTransaction(InventoryNoteFacade::getTransactionTypeId($delta>0?'adjustment_add':'adjustment_deduct'),$stock,$before,$qty,$delta,$adjustment->id,'stock_adjustments',$reason);
            }
            $this->finishMapping($mapping->id,$baseline);
            $this->activity('stock_sync','Shopify → Encore: '.$before.' → '.$qty,[
                'variant'=>$row['variant'],'location'=>$location,'sub_product_id'=>$sub,'inventory_type_id'=>$type,'size_id'=>$size,'color_master_id'=>$color,
                'before'=>$before,'after'=>$qty,'adjustment'=>$delta,'stock_adjustment_id'=>$adjustment->id??null,
            ]);
            return null;
        });

        if (!$plan) return;
        // The plan is committed before the remote write. An interrupted request
        // reserves this mapping from the hourly worker until it is safely retried.
        $result = $this->api->query('mutation($input:InventorySetQuantitiesInput!,$key:String!){inventorySetQuantities(input:$input) @idempotent(key:$key){inventoryAdjustmentGroup{reason} userErrors{code message}}}',[
            'key'=>$plan['key'],'input'=>['name'=>'available','reason'=>'correction','quantities'=>[[
                'inventoryItemId'=>$plan['item'],'locationId'=>$plan['location'],'quantity'=>$plan['after'],'changeFromQuantity'=>$plan['before'],
            ]]],
        ])['inventorySetQuantities']??[];
        if (!empty($result['userErrors'])) {
            // A compare-and-set rejection proves that Shopify did not apply the change.
            // Leave the original mapping in place and permit a fresh preview.
            $codes = array_column($result['userErrors'],'code');
            if (count($codes)===1 && $codes[0]==='CHANGE_FROM_QUANTITY_STALE') {
                DB::table('shopify_stock_matches')->where('id',$plan['mapping'])->update(['manual_sync_plan'=>null]);
            }
            throw new RuntimeException('Shopify rejected stock sync: '.collect($result['userErrors'])->pluck('message')->implode('; '));
        }
        if (empty($result['inventoryAdjustmentGroup'])) throw new RuntimeException('Shopify did not confirm the stock request. Retry the same direction.');
        DB::transaction(function () use ($plan) {
            $this->finishMapping($plan['mapping'],$plan['baseline']);
            $this->activity('stock_sync_to_shopify','Encore → Shopify: '.$plan['before'].' → '.$plan['after'],[
                'variant'=>$plan['variant'],'location'=>$plan['location'],'before'=>$plan['before'],'after'=>$plan['after'],
            ]);
        });
    }

    private function finishMapping(int $id,int $baseline): void
    {
        // Explicit absolute reconciliation includes unattempted local movements
        // through this baseline. Never discard movements created after the preview.
        \App\Models\ShopifyAutoMovement::where('store',$this->api->store())->where('stock_match_id',$id)
            ->where('transaction_log_id','<=',$baseline)->where('status','!=','completed')->whereNull('attempted_at')
            ->update(['status'=>'completed','error'=>'Included in manual stock reconciliation.']);
        DB::table('shopify_stock_matches')->where('id',$id)->update(['outbound_start_id'=>$baseline,'manual_sync_plan'=>null,'updated_at'=>now()]);
    }
}
