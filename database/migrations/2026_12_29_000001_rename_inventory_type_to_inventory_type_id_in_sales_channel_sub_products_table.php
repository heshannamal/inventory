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
            if (Schema::hasColumn('sales_channel_sub_products', 'inventory_type') && !Schema::hasColumn('sales_channel_sub_products', 'inventory_type_id')) {
                $table->renameColumn('inventory_type', 'inventory_type_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_channel_sub_products', function (Blueprint $table) {
            if (Schema::hasColumn('sales_channel_sub_products', 'inventory_type_id') && !Schema::hasColumn('sales_channel_sub_products', 'inventory_type')) {
                $table->renameColumn('inventory_type_id', 'inventory_type');
            }
        });
    }
};
