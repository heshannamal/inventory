<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesChannelSubProduct extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'sales_channel_sub_products';
    public $timestamps = false;
    protected $fillable = [
        'sales_channel_id',
        'sub_product_id',
        'inventory_type_id',
        'is_active',
    ];

    public function salesChannel()
    {
        return $this->belongsTo(SalesChannel::class, 'sales_channel_id');
    }

    public function inventoryType()
    {
        return $this->belongsTo(InventoryType::class, 'inventory_type_id');
    }

    public function masterStock()
    {
        return $this->hasMany(MasterStock::class, 'sub_product_id', 'sub_product_id');
    }

    public function stockQuantity()
    {
        $query = $this->masterStock();
        if ($this->inventory_type_id) {
            $query->where('inventory_type_id', $this->inventory_type_id);
        }
        return $query->sum('stock_qty');
    }

    /**
     * Resolve active sub-product IDs, unique inventory type IDs, and per-sub-product
     * allowed inventory types for a sales channel (querying SalesChannelSubProduct
     * by sales_channel_id only, without filtering it by inventory_type).
     *
     * @return array{
     *     sub_product_ids: int[],
     *     inventory_type_ids: int[],
     *     inventory_types_by_sub_product: array<int, int[]>
     * }
     */
    public static function getAllowedForSalesChannel(int $salesChannelId, ?int $subProductId = null): array
    {
        $query = static::where('sales_channel_id', $salesChannelId)
            ->where('is_active', 1);

        if ($subProductId !== null) {
            $query->where('sub_product_id', $subProductId);
        }

        $entries = $query->get(['sub_product_id', 'inventory_type_id']);

        $subProductIds = [];
        $inventoryTypeIds = [];
        $bySubProduct = [];

        foreach ($entries as $entry) {
            $spId = (int) $entry->sub_product_id;
            $subProductIds[$spId] = $spId;

            if (!isset($bySubProduct[$spId])) {
                $bySubProduct[$spId] = [];
            }

            if ($entry->inventory_type_id !== null && (int) $entry->inventory_type_id > 0) {
                $invId = (int) $entry->inventory_type_id;
                $inventoryTypeIds[$invId] = $invId;
                $bySubProduct[$spId][$invId] = $invId;
            }
        }

        foreach ($bySubProduct as $spId => $invMap) {
            $bySubProduct[$spId] = array_values($invMap);
        }

        return [
            'sub_product_ids' => array_values($subProductIds),
            'inventory_type_ids' => array_values($inventoryTypeIds),
            'inventory_types_by_sub_product' => $bySubProduct,
        ];
    }

    /**
     * Resolve sub-products for a sales channel that have stock_qty > 0
     * in their allowed inventory_type(s) on master_stocks.
     *
     * @return array{
     *     sub_product_ids: int[],
     *     inventory_type_ids: int[],
     *     inventory_types_by_sub_product: array<int, int[]>
     * }
     */
    public static function getInStockForSalesChannel(int $salesChannelId, bool $requireActiveStock = false, ?int $subProductId = null): array
    {
        $allowed = static::getAllowedForSalesChannel($salesChannelId, $subProductId);

        if (empty($allowed['sub_product_ids']) || empty($allowed['inventory_type_ids'])) {
            return [
                'sub_product_ids' => [],
                'inventory_type_ids' => [],
                'inventory_types_by_sub_product' => [],
            ];
        }

        $stockQuery = MasterStock::whereIn('sub_product_id', $allowed['sub_product_ids'])
            ->whereIn('inventory_type_id', $allowed['inventory_type_ids'])
            ->where('stock_qty', '>', 0);

        if ($requireActiveStock) {
            $stockQuery->where('is_active', 1);
        }

        $stockedPairs = $stockQuery->select('sub_product_id', 'inventory_type_id')->distinct()->get();

        $stockedSubIds = [];
        $stockedInvIds = [];
        $stockedBySub = [];

        foreach ($stockedPairs as $pair) {
            $spId = (int) $pair->sub_product_id;
            $invId = (int) $pair->inventory_type_id;
            $allowedForSp = $allowed['inventory_types_by_sub_product'][$spId] ?? [];

            if (in_array($invId, $allowedForSp, true)) {
                $stockedSubIds[$spId] = $spId;
                $stockedInvIds[$invId] = $invId;
                $stockedBySub[$spId][$invId] = $invId;
            }
        }

        foreach ($stockedBySub as $spId => $invMap) {
            $stockedBySub[$spId] = array_values($invMap);
        }

        return [
            'sub_product_ids' => array_values($stockedSubIds),
            'inventory_type_ids' => array_values($stockedInvIds),
            'inventory_types_by_sub_product' => $stockedBySub,
        ];
    }

    /**
     * Filter eager-loaded masterStock collections on SubProduct models so each
     * sub-product only keeps stocks matching its own allowed inventory types.
     */
    public static function filterLoadedMasterStocks($subProducts, array $inventoryTypesBySubProduct): void
    {
        foreach ($subProducts as $subProduct) {
            if (!$subProduct || !$subProduct->relationLoaded('masterStock')) {
                continue;
            }
            $allowedInvIds = $inventoryTypesBySubProduct[(int) $subProduct->id] ?? [];
            $filtered = $subProduct->masterStock
                ->filter(fn ($stock) => in_array((int) $stock->inventory_type_id, $allowedInvIds, true))
                ->values();
            $subProduct->setRelation('masterStock', $filtered);
        }
    }
}

