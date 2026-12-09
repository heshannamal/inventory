<?php

namespace domain\Services\ShopifyService;

use App\Models\{SubProduct, Size, ColorMaster, InventoryType, ShopifyOptionMatch};
use App\Services\ShopifySyncService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ShopifyMappingService
{
    public function __construct(private ShopifySyncService $sync)
    {
    }

    public function suggestions(array $products): array
    {
        $catalog = SubProduct::where('active', 1)->get(['id', 'product_name', 'sub_product_no']);
        $byName = $catalog->groupBy(fn ($product) => $this->normalize($product->product_name));
        $byCode = $catalog->groupBy(fn ($product) => $this->normalize($product->sub_product_no));
        $result = [];

        foreach ($products as $product) {
            $candidates = $byName->get($this->normalize($product['title']), collect());
            if ($candidates->count() !== 1) {
                $codes = collect($product['skus'] ?? [])->filter()->map(fn ($sku) => $this->normalize($sku))->unique();
                $candidates = $codes->flatMap(fn ($code) => $byCode->get($code, collect()))->unique('id');
            }
            if ($candidates->count() === 1) {
                $result[$product['id']] = $candidates->first();
            }
        }

        return $result;
    }

    public function saveProducts(array $rows, int $channel): void
    {
        DB::transaction(function () use ($rows, $channel) {
            foreach ($rows as $row) {
                $this->sync->matchProduct($row['product'], $row['sub_product_id']);
                $this->sync->channel($row['product'], $channel);
            }
        });
    }

    private function normalize(?string $value): string
    {
        return Str::lower(trim(preg_replace('/\s+/u', ' ', $value ?? '')));
    }

    public function optionMatches()
    {
        return ShopifyOptionMatch::where('store', $this->sync->api->store());
    }

    public function saveOption(string $kind, string $value, int $localId): void
    {
        $value = trim($value);
        if ($value === '') throw new RuntimeException('A Shopify option value is required.');

        match ($kind) {
            'size' => Size::where('active', 1)->whereIn('size_type', [1,2])->whereNotIn('id', [17,18,19,20,21,22])->findOrFail($localId),
            'color' => ColorMaster::findOrFail($localId),
            'location' => InventoryType::where('is_active', 1)->findOrFail($localId),
        };

        if ($kind === 'location' && !collect($this->sync->locations())->contains('id', $value)) {
            throw new RuntimeException('Select a valid Shopify location.');
        }

        DB::transaction(function () use ($kind, $value, $localId) {
            $store = $this->sync->api->store();
            ShopifyOptionMatch::updateOrCreate(
                ['match_key' => hash('sha256', $store.'|'.$kind.'|'.$this->normalize($value))],
                ['store' => $store, 'kind' => $kind, 'remote_value' => $value, 'local_id' => $localId]
            );
            $this->sync->activity('option_match', 'Reusable Shopify '.$kind.' mapping saved',
                ['remote_value' => $value, 'local_id' => $localId]);
        });
    }

    public function defaults(array $variants, ?string $location): array
    {
        $options = $this->optionMatches()->get()->keyBy(fn ($row) => $row->kind.'|'.$this->normalize($row->remote_value));
        $result = [];
        foreach ($variants as $variant) {
            $defaults = ['inventory_type_id' => $options->get('location|'.$this->normalize($location))->local_id ?? null];
            foreach ($variant['selectedOptions'] ?? [] as $option) {
                $kind = $this->normalize($option['name']);
                $kind = $kind === 'colour' ? 'color' : $kind;
                if (!in_array($kind, ['size', 'color'], true)) continue;
                $field = $kind === 'size' ? 'size_id' : 'color_master_id';
                $defaults[$field] = $options->get($kind.'|'.$this->normalize($option['value']))->local_id ?? null;
            }
            $result[$variant['id']] = $defaults;
        }
        return $result;
    }
}
