<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'return_status')) {
                $table->string('return_status', 20)->default('none')->after('fulfillment_status')->index();
            }
            if (!Schema::hasColumn('orders', 'original_invoice_total')) {
                $table->decimal('original_invoice_total', 10, 2)->nullable()->after('invoice_total');
            }
            if (!Schema::hasColumn('orders', 'refunded_amount')) {
                $table->decimal('refunded_amount', 10, 2)->default(0.00)->after('paid_amount');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'returned_quantity')) {
                $table->integer('returned_quantity')->default(0)->after('quantity');
            }
            if (!Schema::hasColumn('order_items', 'item_type')) {
                $table->string('item_type', 20)->default('original')->after('is_active');
            }
            if (!Schema::hasColumn('order_items', 'order_return_id')) {
                $table->unsignedBigInteger('order_return_id')->nullable()->after('item_type')->index();
            }
        });

        Schema::table('daily_balances', function (Blueprint $table) {
            if (!Schema::hasColumn('daily_balances', 'cash_refunds')) {
                $table->decimal('cash_refunds', 10, 2)->default(0.00)->after('cash_sales');
            }
            if (!Schema::hasColumn('daily_balances', 'cash_exchange_in')) {
                $table->decimal('cash_exchange_in', 10, 2)->default(0.00)->after('cash_refunds');
            }
        });
    }

    public function down(): void
    {
        Schema::table('daily_balances', function (Blueprint $table) {
            $cols = array_filter(['cash_exchange_in', 'cash_refunds'], fn ($c) => Schema::hasColumn('daily_balances', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            $cols = array_filter(['order_return_id', 'item_type', 'returned_quantity'], fn ($c) => Schema::hasColumn('order_items', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter(['refunded_amount', 'original_invoice_total', 'return_status'], fn ($c) => Schema::hasColumn('orders', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
