<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'returned_items_count')) {
                $table->integer('returned_items_count')->default(0)->after('refunded_amount');
            }
            if (!Schema::hasColumn('orders', 'exchange_items_count')) {
                $table->integer('exchange_items_count')->default(0)->after('returned_items_count');
            }
            if (!Schema::hasColumn('orders', 'returned_sub_total')) {
                $table->decimal('returned_sub_total', 10, 2)->default(0.00)->after('exchange_items_count');
            }
            if (!Schema::hasColumn('orders', 'returned_discount_amount')) {
                $table->decimal('returned_discount_amount', 10, 2)->default(0.00)->after('returned_sub_total');
            }
            if (!Schema::hasColumn('orders', 'returned_sales_tax')) {
                $table->decimal('returned_sales_tax', 10, 2)->default(0.00)->after('returned_discount_amount');
            }
            if (!Schema::hasColumn('orders', 'returned_total')) {
                $table->decimal('returned_total', 10, 2)->default(0.00)->after('returned_sales_tax');
            }
            if (!Schema::hasColumn('orders', 'exchange_sub_total')) {
                $table->decimal('exchange_sub_total', 10, 2)->default(0.00)->after('returned_total');
            }
            if (!Schema::hasColumn('orders', 'exchange_sales_tax')) {
                $table->decimal('exchange_sales_tax', 10, 2)->default(0.00)->after('exchange_sub_total');
            }
            if (!Schema::hasColumn('orders', 'exchange_total')) {
                $table->decimal('exchange_total', 10, 2)->default(0.00)->after('exchange_sales_tax');
            }
            if (!Schema::hasColumn('orders', 'additional_paid_amount')) {
                $table->decimal('additional_paid_amount', 10, 2)->default(0.00)->after('exchange_total');
            }
            if (!Schema::hasColumn('orders', 'exchange_processing_fee')) {
                $table->decimal('exchange_processing_fee', 10, 2)->default(0.00)->after('additional_paid_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter([
                'exchange_processing_fee',
                'additional_paid_amount',
                'exchange_total',
                'exchange_sales_tax',
                'exchange_sub_total',
                'returned_total',
                'returned_sales_tax',
                'returned_discount_amount',
                'returned_sub_total',
                'exchange_items_count',
                'returned_items_count',
            ], fn ($c) => Schema::hasColumn('orders', $c));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
