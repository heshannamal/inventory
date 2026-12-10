<?php

namespace App\Services;

use App\Models\Size;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifySizeMappingService
{
    public function __construct(private ShopifySyncService $sync, private ShopifyPaginationService $pagination)
    {
    }

    public static function normalize(string $label): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u',' ',$label)));
    }

    public static function label(array $variant): ?string
    {
        foreach ($variant['selectedOptions'] ?? [] as $option) {
            if (strtolower(trim($option['name'])) === 'size') return trim($option['value']);
        }
        return null;
    }

    public function sizes(): Collection
    {
        return Size::where('active',1)->whereIn('size_type',[1,2])
            ->whereNotIn('id',[17,18,19,20,21,22])->orderBy('size_name')->get();
    }

    public function mappings(): Collection
    {
        $valid = $this->sizes()->pluck('id')->map(fn ($id)=>(int)$id)->all();
        return DB::table('shopify_size_matches')->where('store',$this->sync->api->store())->get()
            ->filter(fn ($row)=>in_array((int)$row->size_id,$valid,true))
            ->keyBy(fn ($row)=>self::normalize($row->shopify_size));
    }

    public function labels(bool $fresh = false): Collection
    {
        $records = $this->pagination->records(['active-size-options'],fn ($cursor)=>$this->sync->api->query(
            'query($after:String){productVariants(first:100,after:$after,query:"product_status:active"){nodes{id selectedOptions{name value} product{status}} pageInfo{hasNextPage endCursor}}}',
            ['after'=>$cursor])['productVariants'],!$fresh);
        return $records->filter(fn ($row)=>($row['product']['status']??null)==='ACTIVE')
            ->map(fn ($row)=>self::label($row))->filter(fn ($label)=>$label!==null && $label!=='')
            ->unique(fn ($label)=>self::normalize($label))->sort(SORT_NATURAL|SORT_FLAG_CASE)->values();
    }

    public function save(array $rows): void
    {
        $store = $this->sync->api->store();
        $labels = $this->labels(true)->keyBy(fn ($label)=>self::normalize($label));
        $valid = $this->sizes()->pluck('id')->map(fn ($id)=>(int)$id)->all();
        DB::transaction(function () use ($rows,$store,$labels,$valid) {
            foreach ($rows as $row) {
                $normalized = self::normalize($row['label']);
                if (!$labels->has($normalized)) throw new RuntimeException('Shopify size no longer available: '.$row['label']);
                $key = hash('sha256',$store.'|'.$normalized);
                $size = $row['size_id'] ?? null;
                if (!$size) {
                    DB::table('shopify_size_matches')->where('source_key',$key)->delete();
                    continue;
                }
                if (!in_array((int)$size,$valid,true)) throw new RuntimeException('Selected Encore size is unavailable.');
                $old = DB::table('shopify_size_matches')->where('source_key',$key)->first();
                DB::table('shopify_size_matches')->updateOrInsert(['source_key'=>$key],[
                    'store'=>$store,'shopify_size'=>$labels->get($normalized),'size_id'=>$size,
                    'created_at'=>$old->created_at??now(),'updated_at'=>now(),
                ]);
            }
            $this->sync->activity('size_mapping','Global Shopify size mappings saved',['count'=>count($rows)]);
        });
    }
}
