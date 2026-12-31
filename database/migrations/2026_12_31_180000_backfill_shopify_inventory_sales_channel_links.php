<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = Schema::connection('mysql');
        foreach (['sales_channel_sub_products', 'shopify_product_matches', 'shopify_stock_matches', 'sales_channels', 'inventory_types'] as $table) {
            if (!$schema->hasTable($table)) return;
        }
        if (!$schema->hasColumn('sales_channel_sub_products', 'inventory_type_id')
            || !$schema->hasColumn('shopify_product_matches', 'default_inventory_type_id')) return;

        $db = DB::connection('mysql');
        $db->table('sales_channel_sub_products')
            ->whereNull('inventory_type_id')->whereNull('deleted_at')->where('is_active', 1)
            ->chunkById(200, function ($legacyLinks) use ($db) {
                foreach ($legacyLinks as $legacy) {
                    $db->transaction(function () use ($db, $legacy) {
                        $links = $db->table('sales_channel_sub_products')
                            ->where('sales_channel_id', $legacy->sales_channel_id)
                            ->where('sub_product_id', $legacy->sub_product_id)
                            ->lockForUpdate()->get();

                        // Never overwrite or resurrect an existing inventory-specific decision.
                        if ($links->count() !== 1 || (int)$links->first()->id !== (int)$legacy->id
                            || $links->first()->inventory_type_id !== null
                            || $links->first()->deleted_at !== null || !(bool)$links->first()->is_active) return;

                        if (!$db->table('sales_channels')->where('id', $legacy->sales_channel_id)
                            ->where('is_active', 1)->whereNull('deleted_at')->exists()) return;

                        $matches = $db->table('shopify_product_matches')
                            ->where('sub_product_id', $legacy->sub_product_id)
                            ->where('sales_channel_id', $legacy->sales_channel_id)
                            ->get(['id', 'default_inventory_type_id']);
                        if ($matches->isEmpty()) return;

                        $stockTypes = $db->table('shopify_stock_matches')
                            ->whereIn('product_match_id', $matches->pluck('id'))
                            ->pluck('inventory_type_id');
                        $types = $matches->pluck('default_inventory_type_id')->merge($stockTypes)
                            ->map(fn ($id) => (int)$id)->filter(fn ($id) => $id > 0)->unique()->values();

                        // Only recover a single, unambiguous inventory from saved Shopify mappings.
                        if ($types->count() !== 1) return;
                        $type = $types->first();
                        if (!$db->table('inventory_types')->where('id', $type)
                            ->where('is_active', 1)->whereNull('deleted_at')->exists()) return;

                        $db->table('sales_channel_sub_products')->where('id', $legacy->id)
                            ->whereNull('inventory_type_id')->whereNull('deleted_at')->where('is_active', 1)
                            ->update(['inventory_type_id' => $type]);
                    });
                }
            });
    }

    public function down(): void
    {
        // Data repair only: reverting would remove legitimate scoped assignments,
        // including assignments that may have been edited after this migration.
    }
};
