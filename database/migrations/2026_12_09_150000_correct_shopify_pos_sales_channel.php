<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            if (!DB::table('orders')->where('order_source', 'shopify_pos')->exists()) {
                return;
            }

            if (!DB::table('sales_channels')->where('id', 2)->exists()) {
                throw new RuntimeException('Sales channel ID 2 is missing. Configure Encore Custom before migrating Shopify POS orders.');
            }

            DB::table('order_items')->whereIn('order_id', function ($query) {
                $query->select('id')->from('orders')->where('order_source', 'shopify_pos');
            })->update(['sales_channel_id' => 2]);

            DB::table('orders')->where('order_source', 'shopify_pos')->update(['sales_channel_id' => 2]);
        });
    }

    public function down(): void
    {
        // Data correction: the previous channel cannot be inferred reliably.
    }
};
