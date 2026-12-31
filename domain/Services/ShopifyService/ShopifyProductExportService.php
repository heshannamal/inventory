<?php

namespace domain\Services\ShopifyService;

use App\Models\{SubProduct, MasterStock, InventoryTransactionLog, InventoryType, SalesChannelSubProduct, ShopifyAutoSyncLog, ShopifySyncSetting};
use App\Services\ShopifySyncService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/** Export new Encore Custom products without overwriting an existing Shopify listing. */
class ShopifyProductExportService
{
    public function __construct(private ShopifySyncService $sync) {}

    public function run(ShopifySyncSetting $setting, array $snapshot): int
    {
        if ($setting->export_start_id === null) {
            // Existing catalogue is deliberately not bulk-published on upgrade.
            $setting->export_start_id = (int) SubProduct::max('id');
            $setting->save();
        }
        $explicit = array_filter(array_map('intval',explode(',',(string)config('services.shopify.export_product_ids'))));
        $linked = $this->sync->matches()->pluck('sub_product_id')->all();
        $channel = SalesChannelSubProduct::where('sales_channel_id',2)->where('is_active',1)->pluck('sub_product_id')->unique()->values()->all();
        $candidates = SubProduct::where('active',1)->whereIn('id',$channel)->whereNotIn('id',$linked)
            ->where(fn ($q) => $q->where('id','>',$setting->export_start_id)->orWhereIn('id',$explicit))
            ->orderBy('id')->get();
        $errors = 0;
        foreach ($candidates as $product) {
            try {
                if (!ShopifySyncSetting::whereKey($setting->id)->where('automatic_sync',true)->exists()) break;
                $this->export($setting,$product,$snapshot,in_array((int)$product->id,$explicit,true));
            } catch (\Throwable $e) {
                $errors++;
                report($e);
                $message = $e instanceof RuntimeException && !($e instanceof \Illuminate\Database\QueryException)
                    ? $e->getMessage() : class_basename($e).': see Laravel application log';
                $this->log($setting,'error',$product->product_name.': '.Str::limit($message,1000));
            }
        }
        return $errors;
    }

    private function export(ShopifySyncSetting $setting, SubProduct $product, array $snapshot, bool $explicit): void
    {
        $handle = 'encore-inventory-'.$product->id;
        $tag = 'encore-inventory-id-'.$product->id;
        $saved = DB::table('shopify_product_exports')->where('store',$setting->store)->where('sub_product_id',$product->id)->first();
        $remote = $this->remote($handle);
        if (!$saved) {
            if ($remote) throw new RuntimeException('Reserved product handle already exists; match it manually.');
            // An unmatched Shopify catalogue may contain the same product under a different name.
            // Explicitly selected exports may proceed after checking existing titles.
            if (!$explicit && $snapshot['pendingProducts']->isNotEmpty()) {
                $this->log($setting,'pending',$product->product_name.': existing unmatched Shopify products require review; select this product explicitly if it is new.');
                return;
            }
            $title = trim((string)$product->product_name);
            if ($title === '') throw new RuntimeException('Missing product title.');
            $query = 'title:"'.addcslashes($title, "\"\\").'"';
            $existing = $this->sync->api->listing('products',null,$query,100);
            if ($existing['pageInfo']['hasNextPage'] || collect($existing['nodes'])->contains(fn ($item)=>mb_strtolower(trim($item['title']))===mb_strtolower($title))) {
                $this->log($setting,'pending',$title.': possible existing Shopify product; match it instead.');
                return;
            }
            $plan = $this->plan($setting,$product,$handle,$tag);
        } else {
            $plan = json_decode($saved->plan,true,512,JSON_THROW_ON_ERROR);
        }

        if (!$remote) {
            $result = $this->sync->api->query('mutation($input:ProductSetInput!,$identifier:ProductSetIdentifiers!){productSet(input:$input,identifier:$identifier,synchronous:true){product{id} userErrors{field message code}}}',[
                'input'=>$plan['input'],'identifier'=>['handle'=>$handle],
            ])['productSet']??[];
            if (!empty($result['userErrors']) || empty($result['product']['id'])) {
                throw new RuntimeException('Product creation rejected: '.collect($result['userErrors']??[])->pluck('message')->implode('; '));
            }
            $remote = $this->remote($handle);
        }
        if (!$remote || $remote['status'] !== 'ACTIVE' || !in_array($tag,$remote['tags'],true)) {
            throw new RuntimeException('Exported product identity could not be verified.');
        }
        $variants = collect($remote['variants']['nodes'])->keyBy('sku');
        if ($remote['variants']['pageInfo']['hasNextPage'] || $variants->count() !== count($plan['stocks'])) throw new RuntimeException('Exported variants require review.');
        DB::transaction(function () use ($setting,$product,$remote,$variants,$plan) {
            if ($this->sync->matches()->where('sub_product_id',$product->id)->exists() || $this->sync->matches()->where('product_gid',$remote['id'])->exists()) throw new RuntimeException('Product was matched during export. Review existing mapping.');
            $id = DB::table('shopify_product_matches')->insertGetId([
                'store'=>$setting->store,'product_gid'=>$remote['id'],'sub_product_id'=>$product->id,'sales_channel_id'=>2,
                'source_key'=>hash('sha256',$setting->store.'|'.$remote['id']),'created_at'=>now(),'updated_at'=>now(),
            ]);
            foreach ($plan['stocks'] as $sku=>$stock) {
                $variant = $variants->get($sku);
                if (!$variant || !$variant['inventoryItem']['tracked']) throw new RuntimeException('Exported stock SKU not found: '.$sku);
                $target = hash('sha256',implode('|',[$product->id,$stock['type'],$stock['size'],$stock['color']??'null']));
                DB::table('shopify_stock_matches')->insert([
                    'product_match_id'=>$id,'variant_gid'=>$variant['id'],'location_gid'=>$stock['location'],
                    'inventory_type_id'=>$stock['type'],'size_id'=>$stock['size'],'color_master_id'=>$stock['color'],
                    'source_key'=>hash('sha256',$setting->store.'|'.$variant['id'].'|'.$stock['location']),
                    'target_key'=>$target,'outbound_start_id'=>$stock['baseline'],'created_at'=>now(),'updated_at'=>now(),
                ]);
            }
            $this->log($setting,'success',$product->product_name.' created/matched in Shopify with '.count($plan['stocks']).' variants.');
        });
    }

    private function remote(string $handle): ?array
    {
        return $this->sync->api->query('query($handle:String!){productByIdentifier(identifier:{handle:$handle}){id status tags variants(first:100){nodes{id sku inventoryItem{tracked}} pageInfo{hasNextPage}}}}',['handle'=>$handle])['productByIdentifier']??null;
    }

    private function plan(ShopifySyncSetting $setting, SubProduct $product, string $handle, string $tag): array
    {
        $matches = $this->sync->matches()->where('sales_channel_id',2)->pluck('id');
        $locationMap = DB::table('shopify_stock_matches')->whereIn('product_match_id',$matches)->get()->groupBy('inventory_type_id');
        $locations = collect($this->sync->locations())->pluck('id')->all();
        $price = $product->retailPrice?->price;
        if (!is_numeric($price) || (float)$price <= 0) throw new RuntimeException('Retail price is missing or invalid.');
        return DB::transaction(function () use ($setting,$product,$handle,$tag,$locationMap,$locations,$price) {
            $allowedInventoryTypes = SalesChannelSubProduct::where('sales_channel_id',2)
                ->where('sub_product_id',$product->id)
                ->where('is_active',1)
                ->whereNotNull('inventory_type_id')
                ->pluck('inventory_type_id')
                ->unique()
                ->values()
                ->all();
            if (empty($allowedInventoryTypes)) throw new RuntimeException('Assign an inventory type to this product for Encore Custom (sales channel 2) first.');
            $rows = MasterStock::where('sub_product_id',$product->id)->whereIn('inventory_type_id',$allowedInventoryTypes)->where('is_active',1)->lockForUpdate()->get();
            if ($rows->isEmpty() || $rows->count()>100) throw new RuntimeException('Export requires 1–100 active stock variants.');
            // Avoid creating duplicate size/color variants across multiple inventories.
            if ($rows->pluck('inventory_type_id')->unique()->count()!==1) throw new RuntimeException('Multiple Encore inventory types require explicit location mapping.');
            $type = $rows->first()->inventory_type_id;
            $mapped = $locationMap->get($type,collect())->pluck('location_gid')->unique()->values();
            if ($mapped->count()!==1 || !in_array($mapped->first(),$locations,true) || !InventoryType::whereKey($type)->where('is_active',1)->exists()) throw new RuntimeException('No unique active Shopify location is mapped to this inventory type.');
            $location = $mapped->first();
            $stockPlan = $variants = $sizes = $colors = $seen = [];
            $useColor = $rows->pluck('color_master_id')->unique()->count()>1;
            foreach ($rows as $stock) {
                $size = trim((string)$stock->size?->size_name);
                $color = $stock->color_master_id ? trim((string)($stock->color?->pantone_code ?? $stock->color?->hex)) : 'Common';
                if ($size==='' || ($useColor && $color==='') || (int)$stock->stock_qty<0) throw new RuntimeException('Missing size/color or negative quantity.');
                $key = mb_strtolower($size.'|'.($useColor?$color:''));
                if (isset($seen[$key])) throw new RuntimeException('Duplicate size/color combinations require review.');
                $seen[$key] = true;
                $sizes[$size] = ['name'=>$size];
                $options = [['optionName'=>'Size','name'=>$size]];
                if ($useColor) {
                    $colors[$color] = ['name'=>$color];
                    $options[] = ['optionName'=>'Color','name'=>$color];
                }
                $sku = 'ENCORE-STOCK-'.$stock->id;
                $variants[] = ['sku'=>$sku,'price'=>(string)$price,'optionValues'=>$options,'inventoryItem'=>['tracked'=>true],
                    'inventoryQuantities'=>[['locationId'=>$location,'name'=>'available','quantity'=>(int)$stock->stock_qty]]];
                $baseline = (int)InventoryTransactionLog::where('sub_product_id',$product->id)->where('inventory_type_id',$type)
                    ->where('size_id',$stock->size_id)->where('color_master_id',$stock->color_master_id)->max('id');
                $stockPlan[$sku] = ['type'=>$type,'size'=>$stock->size_id,'color'=>$stock->color_master_id,'location'=>$location,'baseline'=>$baseline];
            }
            $options = [['name'=>'Size','values'=>array_values($sizes)]];
            if ($useColor) $options[] = ['name'=>'Color','values'=>array_values($colors)];
            $plan = ['input'=>['title'=>$product->product_name,'handle'=>$handle,'tags'=>[$tag],'status'=>'ACTIVE','productOptions'=>$options,'variants'=>$variants],'stocks'=>$stockPlan];
            DB::table('shopify_product_exports')->insert(['store'=>$setting->store,'sub_product_id'=>$product->id,'plan'=>json_encode($plan,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]);
            return $plan;
        });
    }

    private function log(ShopifySyncSetting $setting,string $status,string $message): void
    {
        ShopifyAutoSyncLog::create(['store'=>$setting->store,'action'=>'product_export','status'=>$status,'message'=>$message]);
    }
}
