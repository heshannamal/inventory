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
    public function completion(array $productIds, $matches, array $locations, ShopifyPaginationService $pagination): array
    {
        $result = array_fill_keys($productIds, 'Not synced');
        $mapped = $matches->only($productIds)->filter(fn ($match) => $match->sales_channel_id);

        if ($mapped->isEmpty()) {
            return $result;
        }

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
                if ($mapping && $rows->count() === 1 && (bool)$rows->first()->is_active
                    && is_int($qty) && $qty >= 0 && (int)$rows->first()->stock_qty === $qty) {
                    $done[$id] = ($done[$id] ?? 0) + 1;
                } else {
                    $pending[$id] = ($pending[$id] ?? 0) + 1;
                }
            }
        }

        foreach ($mapped as $id => $match) {
            $result[$id] = ($done[$id] ?? 0) > 0 && ($pending[$id] ?? 0) === 0
                ? 'Synced' : 'Partially synced';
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

    public function channel(string $gid,int $channel): void
    {
        DB::transaction(function() use($gid,$channel){
            $match=$this->matches()->where('product_gid',$gid)->lockForUpdate()->first();
            if (!$match) throw new RuntimeException('Match a local product first.');
            SalesChannel::where('is_active',1)->whereKey($channel)->lockForUpdate()->firstOrFail();
            SubProduct::where('active',1)->findOrFail($match->sub_product_id);
            $link=SalesChannelSubProduct::withTrashed()->where('sales_channel_id',$channel)->where('sub_product_id',$match->sub_product_id)->lockForUpdate()->first();
            if ($link) {
                abort_unless(auth()->user()->can('edit sales channel sub product'),403);
                if ($link->trashed()) $link->restore();
                $link->update(['is_active'=>1]);
            } else {
                abort_unless(auth()->user()->can('create sales channel sub product'),403);
                SalesChannelSubProduct::create(['sales_channel_id'=>$channel,'sub_product_id'=>$match->sub_product_id,'is_active'=>1]);
            }
            DB::table('shopify_product_matches')->where('id',$match->id)->update(['sales_channel_id'=>$channel,'updated_at'=>now()]);
            $this->activity('channel_sync','Sales channel product synchronized',['product'=>$gid,'sales_channel_id'=>$channel,'sub_product_id'=>$match->sub_product_id]);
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

    public function sync(array $rows,string $location): int
    {
        $lock = \Illuminate\Support\Facades\Cache::lock('shopify.auto.'.hash('sha256',$this->api->store()),7200);
        if (!$lock->get()) throw new RuntimeException('Automatic synchronization is running; try again shortly.');
        try {
            return $this->syncRows($rows,$location);
        } finally {
            $lock->release();
        }
    }

    private function syncRows(array $rows,string $location): int
    {
        $automatic = \App\Models\ShopifySyncSetting::where('store',$this->api->store())->where('automatic_sync',true)->exists();
        // Retrieve authoritative quantities before opening local transactions.
        $ids=array_column($rows,'variant');
        $nodes=$this->api->query('query($ids:[ID!]!,$location:ID!){nodes(ids:$ids){... on ProductVariant{id product{id status} inventoryItem{tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity}}}}}}',['ids'=>$ids,'location'=>$location])['nodes'];
        $remote=collect($nodes)->filter()->keyBy('id');
        return DB::transaction(function() use($rows,$location,$remote,$automatic){
            $count=0;
            foreach($rows as $row){
                $variant=$remote->get($row['variant']);
                $qty=$variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity'] ?? null;
                if (!$variant || !($variant['inventoryItem']['tracked'] ?? false) || !is_int($qty) || $qty<0) throw new RuntimeException('Only tracked Shopify stock with a non-negative quantity can be imported.');
                if (($variant['product']['status']??null)!=='ACTIVE') throw new RuntimeException('Only active Shopify products can be synchronized.');
                $match=$this->matches()->where('product_gid',$variant['product']['id'])->lockForUpdate()->first();
                if (!$match || !$match->sales_channel_id || !SalesChannelSubProduct::where('sales_channel_id',$match->sales_channel_id)->where('sub_product_id',$match->sub_product_id)->where('is_active',1)->exists()) throw new RuntimeException('Sync the product to a sales channel first.');
                $sub=(int)$match->sub_product_id;
                SubProduct::where('active',1)->findOrFail($sub);
                $type=(int)$row['inventory_type_id']; $size=(int)$row['size_id']; $color=empty($row['color_master_id'])?null:(int)$row['color_master_id'];
                InventoryType::where('is_active',1)->findOrFail($type);
                Size::where('active',1)->whereIn('size_type',[1,2])->whereNotIn('id',[17,18,19,20,21,22])->findOrFail($size);
                if ($color!==null) ColorMaster::findOrFail($color);
                $source=hash('sha256',$this->api->store().'|'.$row['variant'].'|'.$location);
                $target=hash('sha256',implode('|',[$sub,$type,$size,$color??'null']));
                $saved=DB::table('shopify_stock_matches')->where('source_key',$source)->lockForUpdate()->first();
                if ($saved && $automatic) throw new RuntimeException('Existing mapped stock is handled by automatic synchronization. Turn it OFF for manual reconciliation.');
                if ($saved && ((int)$saved->product_match_id !== (int)$match->id
                    || $saved->target_key !== $target
                    || (int)$saved->inventory_type_id !== $type
                    || (int)$saved->size_id !== $size
                    || ($saved->color_master_id === null ? null : (int)$saved->color_master_id) !== $color)) {
                    throw new RuntimeException('Existing stock mappings cannot be changed during reconciliation.');
                }
                if (DB::table('shopify_stock_matches')->where('target_key',$target)->where('source_key','!=',$source)->exists()) throw new RuntimeException('Another Shopify variant or location already uses this destination.');
                DB::table('shopify_stock_matches')->updateOrInsert(['source_key'=>$source],['target_key'=>$target,'product_match_id'=>$match->id,'variant_gid'=>$row['variant'],'location_gid'=>$location,'inventory_type_id'=>$type,'size_id'=>$size,'color_master_id'=>$color,'created_at'=>$saved->created_at??now(),'updated_at'=>now()]);
                $stocks=MasterStock::where('sub_product_id',$sub)->where('inventory_type_id',$type)->where('size_id',$size)->where('color_master_id',$color)->lockForUpdate()->get();
                if ($stocks->count()>1) throw new RuntimeException('Duplicate local stock rows require review before synchronization.');
                $stock=$stocks->first();
                if ($stock && !(bool)$stock->is_active) throw new RuntimeException('The mapped local stock record is inactive. Activate it before synchronization.');
                $before=(int)($stock->stock_qty??0); $delta=$qty-$before;
                if ((int)$row['expected_local']!==$before) throw new RuntimeException('Local stock changed. Refresh the preview and confirm again.');
                if ((int)$row['expected_shopify']!==$qty) throw new RuntimeException('Shopify stock changed. Refresh and confirm again.');
                if (!$stock && $delta===0) {
                    $stock=InventoryStockFacade::addStock(['inventory_type_id'=>$type,'sub_product_id'=>$sub,'size_id'=>$size,'color_master_id'=>$color,'stock_qty'=>0]);
                }
                if ($delta!==0){
                    $reason=' Synced from shopify.('.now()->format('Y-m-d H:i:s').')';
                    $payload=['inventory_type_id'=>$type,'sub_product_id'=>$sub,'size_id'=>$size,'color_master_id'=>$color,'quantity'=>$delta,'reason'=>$reason];
                    if ($stock){$stock->stock_qty=$qty;$stock->save();}
                    else {$stock=InventoryStockFacade::addStock($payload+['stock_qty'=>$qty]);}
                    $adjustment=InventoryStockFacade::addStockAdjustment($payload,$stock);
                    $transactionType=InventoryNoteFacade::getTransactionTypeId($delta>0?'adjustment_add':'adjustment_deduct');
                    InventoryNoteFacade::logTransaction($transactionType,$stock,$before,$qty,$delta,$adjustment->id,'stock_adjustments',$reason);
                    $count++;
                }
                // Initial import is the baseline; do not replay movements already included in that balance.
                $baseline = (int)\App\Models\InventoryTransactionLog::where('sub_product_id',$sub)->where('inventory_type_id',$type)->where('size_id',$size)->where('color_master_id',$color)->max('id');
                DB::table('shopify_stock_matches')->where('source_key',$source)->update(['outbound_start_id'=>$baseline]);
                $this->activity('stock_sync','Stock synchronized: '.$before.' → '.$qty,['variant'=>$row['variant'],'location'=>$location,'sub_product_id'=>$sub,'inventory_type_id'=>$type,'size_id'=>$size,'color_master_id'=>$color,'before'=>$before,'after'=>$qty,'adjustment'=>$delta,'stock_adjustment_id'=>$delta!==0?$adjustment->id:null]);
            }
            return $count;
        },3);
    }
}
