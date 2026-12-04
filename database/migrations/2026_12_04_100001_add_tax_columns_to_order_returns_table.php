<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_returns', function (Blueprint $table) {
            if (!Schema::hasColumn('order_returns', 'sales_tax_rate')) {
                $table->decimal('sales_tax_rate', 8, 4)->default(0.0000)->after('returned_tax');
            }
            if (!Schema::hasColumn('order_returns', 'net_tax_amount')) {
                // exchange_tax - returned_tax (< 0 = tax paid back to customer, > 0 = tax collected from customer)
                $table->decimal('net_tax_amount', 10, 2)->default(0.00)->after('exchange_tax');
            }
        });

        // Backfill net_tax_amount for any existing records
        if (Schema::hasTable('order_returns')) {
            DB::statement('UPDATE order_returns SET net_tax_amount = ROUND(COALESCE(exchange_tax, 0) - COALESCE(returned_tax, 0), 2)');
        }
    }

    public function down(): void
    {
        Schema::table('order_returns', function (Blueprint $table) {
            $cols = array_filter(['net_tax_amount', 'sales_tax_rate'], fn ($c) => Schema::hasColumn('order_returns', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
