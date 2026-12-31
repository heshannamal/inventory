<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales_channel_sub_products', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_channel_sub_products', 'inventory_type')) {
                $table->integer('inventory_type')->nullable()->after('sub_product_id');
                $table->index(
                    ['sales_channel_id', 'sub_product_id', 'inventory_type'],
                    'scsp_channel_sub_inventory_idx'
                );
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_channel_sub_products', function (Blueprint $table) {
            if (Schema::hasColumn('sales_channel_sub_products', 'inventory_type')) {
                $table->dropIndex('scsp_channel_sub_inventory_idx');
                $table->dropColumn('inventory_type');
            }
        });
    }
};
