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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_fee_rate', 10, 2)->default(0.00)->after('shipping_fee');
            $table->decimal('sales_tax_rate', 10, 2)->default(0.00)->after('sales_tax');
        });

        Schema::table('order_payment_details', function (Blueprint $table) {
            $table->decimal('shipping_fee_rate', 10, 2)->default(0.00)->after('shipping_fee');
            $table->decimal('sales_tax_rate', 10, 2)->default(0.00)->after('sales_tax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_fee_rate', 'sales_tax_rate']);
        });

        Schema::table('order_payment_details', function (Blueprint $table) {
            $table->dropColumn(['shipping_fee_rate', 'sales_tax_rate']);
        });
    }
};

