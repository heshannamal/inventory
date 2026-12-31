<?php

namespace domain\Services\SalesChannelSubProductService;

use App\Models\SalesChannelSubProduct;
use App\Models\SubProduct;
use Carbon\Carbon;

class SalesChannelSubProductService
{
    protected $sales_channel_sub_product;

    public function __construct()
    {
        $this->sales_channel_sub_product = new SalesChannelSubProduct();
    }

    public function getAllByChannel($salesChannelId)
    {
        return $this->sales_channel_sub_product
            ->with('inventoryType')
            ->where('sales_channel_id', $salesChannelId)
            ->get();
    }

    public function getAllActiveByChannel($salesChannelId, $inventoryTypeId = null)
    {
        $query = $this->sales_channel_sub_product
            ->where('sales_channel_id', $salesChannelId)
            ->where('is_active', 1);

        if ($inventoryTypeId !== null && $inventoryTypeId !== '') {
            $query->where('inventory_type_id', (int) $inventoryTypeId);
        }

        return $query->get();
    }

    public function getById($id)
    {
        return $this->sales_channel_sub_product->with('inventoryType')->find($id);
    }

    public function storeSalesChannelSubProduct($data)
    {
        $rawInventoryType = $data['inventory_type_id'] ?? $data['inventory_type'] ?? null;
        $inventoryTypeId = $rawInventoryType !== null && $rawInventoryType !== ''
            ? (int) $rawInventoryType
            : null;
        $data['inventory_type_id'] = $inventoryTypeId;

        // Check if the relationship already exists for this inventory type
        $existingQuery = $this->sales_channel_sub_product
            ->where('sales_channel_id', $data['sales_channel_id'])
            ->where('sub_product_id', $data['sub_product_id']);

        if ($inventoryTypeId !== null) {
            $existingQuery->where('inventory_type_id', $inventoryTypeId);
        } else {
            $existingQuery->whereNull('inventory_type_id');
        }

        $existing = $existingQuery->first();

        if ($existing) {
            throw new \Exception('This sub product is already assigned to this sales channel for this inventory type.');
        }

        // Set default is_active if not provided
        if (!isset($data['is_active'])) {
            $data['is_active'] = 1;
        }

        $this->sales_channel_sub_product->create($data);
    }

    public function updateSalesChannelSubProduct($data, $id)
    {
        $channelSubProduct = $this->getById($id);

        if (!array_key_exists('inventory_type_id', $data) && array_key_exists('inventory_type', $data)) {
            $data['inventory_type_id'] = $data['inventory_type'];
        }

        // Check if updating would create a duplicate
        if (isset($data['sales_channel_id']) && isset($data['sub_product_id'])) {
            $inventoryTypeId = array_key_exists('inventory_type_id', $data)
                ? ($data['inventory_type_id'] !== '' && $data['inventory_type_id'] !== null ? (int) $data['inventory_type_id'] : null)
                : $channelSubProduct->inventory_type_id;

            $existingQuery = $this->sales_channel_sub_product
                ->where('sales_channel_id', $data['sales_channel_id'])
                ->where('sub_product_id', $data['sub_product_id'])
                ->where('id', '!=', $id);

            if ($inventoryTypeId !== null) {
                $existingQuery->where('inventory_type_id', $inventoryTypeId);
            } else {
                $existingQuery->whereNull('inventory_type_id');
            }

            if ($existingQuery->first()) {
                throw new \Exception('This sub product is already assigned to this sales channel for this inventory type.');
            }
        }

        $channelSubProduct->update($data);
        return $channelSubProduct;
    }

    public function destroySalesChannelSubProduct($id)
    {
        $channelSubProduct = $this->getById($id);
        $channelSubProduct->delete();
    }

    public function getSubProductsForSelect($salesChannelId = null, $inventoryTypeId = null, $search = null)
    {
        $query = SubProduct::with('product');

        if ($salesChannelId && $inventoryTypeId !== null && $inventoryTypeId !== '') {
            // Get sub product IDs already assigned to this channel and inventory type
            $assignedIds = $this->sales_channel_sub_product
                ->where('sales_channel_id', $salesChannelId)
                ->where('inventory_type_id', (int) $inventoryTypeId)
                ->pluck('sub_product_id')
                ->toArray();

            // Exclude already assigned sub products
            $query->whereNotIn('id', $assignedIds);
        }

        if ($search !== null && trim((string) $search) !== '') {
            $term = trim((string) $search);
            $query->where(function ($q) use ($term) {
                $q->where('product_name', 'like', "%{$term}%")
                  ->orWhere('sub_product_no', 'like', "%{$term}%");
            });
        }

        return $query->select('id', 'sub_product_no', 'product_name', 'parent_product_id')
            ->get()
            ->map(function($subProduct) {
                $name = $subProduct->product_name ?? $subProduct->sub_product_no ?? 'N/A';
                return [
                    'id' => $subProduct->id,
                    'text' => $name . ' (' . $subProduct->sub_product_no . ')'
                ];
            });
    }
}

