<?php

namespace domain\Services\ShopifyService;

use App\Models\ShopifyStockMatch;
use App\Services\ShopifySyncService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifyActivationService
{
    public function __construct(private ShopifySyncService $sync)
    {
    }

    public function enableOutbound(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            $matches = $this->sync->matches()->get()->keyBy('id');
            $rows = ShopifyStockMatch::whereIn('id', $ids)->whereIn('product_match_id', $matches->keys())->lockForUpdate()->get();
            if ($rows->count() !== count($ids)) throw new RuntimeException('Invalid mappings.');
            foreach ($rows as $row) {
                if (!$row->initialized_at || !$row->sync_requested_at || $row->paused_at) throw new RuntimeException('Verify and request activation first.');
                if ($row->outbound_enabled_at) continue;
                $match = $matches->get($row->product_match_id);
                $stocks = \App\Models\MasterStock::where('sub_product_id', $match->sub_product_id)
                    ->where('inventory_type_id', $row->inventory_type_id)->where('size_id', $row->size_id)
                    ->where('color_master_id', $row->color_master_id)->lockForUpdate()->get();
                if ($stocks->count() !== 1) throw new RuntimeException('A unique local stock record is required.');
                $variant = $this->sync->api->query('query($id:ID!,$location:ID!){productVariant(id:$id){product{status} inventoryItem{tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity}}}}}', ['id'=>$row->variant_gid,'location'=>$row->location_gid])['productVariant'] ?? null;
                $qty = $variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity'] ?? null;
                if (($variant['product']['status'] ?? null) !== 'ACTIVE' || !($variant['inventoryItem']['tracked'] ?? false) || !is_int($qty) || $qty !== (int)$stocks->first()->stock_qty) {
                    throw new RuntimeException('Local and Shopify stock must agree before outbound activation.');
                }
                $row->outbound_enabled_at = now();
                $row->save();
                $this->sync->activity('outbound_enabled', 'Outbound stock movements enabled', ['stock_match_id'=>$row->id]);
            }
        });
    }

    public function requestActivation(array $ids, bool $enable): void
    {
        DB::transaction(function () use ($ids, $enable) {
            $matches = $this->sync->matches()->get()->keyBy('id');
            $rows = ShopifyStockMatch::whereIn('id', $ids)
                ->whereIn('product_match_id', $matches->keys())
                ->lockForUpdate()->get();

            if ($rows->count() !== count($ids)) {
                throw new RuntimeException('One or more stock mappings are unavailable.');
            }

            foreach ($rows as $row) {
                if ($enable && !$row->initialized_at) {
                    throw new RuntimeException('Verify initial stock before requesting synchronization.');
                }

                if ($enable) {
                    $row->sync_requested_at ??= now();
                    $row->paused_at = null;
                } else {
                    $row->sync_requested_at = null;
                    $row->paused_at = now();
                }
                $row->save();

                $this->sync->activity($enable ? 'sync_requested' : 'sync_paused',
                    $enable ? 'Automatic synchronization requested' : 'Synchronization paused',
                    ['stock_match_id' => $row->id, 'variant' => $row->variant_gid, 'location' => $row->location_gid]);
            }
        });
    }
}
