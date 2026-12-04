<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_returns')) {
            Schema::create('order_returns', function (Blueprint $table) {
                $table->id();
                $table->string('return_no', 50)->unique();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('processed_by')->nullable()->index();
                $table->unsignedBigInteger('authorized_by')->nullable();

                $table->string('channel', 20)->default('pos')->index(); // pos | online
                $table->unsignedBigInteger('inventory_type_id')->nullable();
                $table->unsignedBigInteger('sales_channel_id')->nullable();

                $table->string('return_type', 20)->default('refund'); // refund | exchange
                $table->string('status', 30)->default('completed')->index();
                // requested | approved | label_created | in_transit | received | completed | rejected | cancelled

                $table->decimal('returned_sub_total', 10, 2)->default(0.00);
                $table->decimal('returned_discount', 10, 2)->default(0.00);
                $table->decimal('returned_tax', 10, 2)->default(0.00);
                $table->decimal('return_credit_total', 10, 2)->default(0.00);

                $table->decimal('exchange_sub_total', 10, 2)->default(0.00);
                $table->decimal('exchange_discount', 10, 2)->default(0.00);
                $table->decimal('exchange_tax', 10, 2)->default(0.00);
                $table->decimal('exchange_total', 10, 2)->default(0.00);

                // exchange_total - return_credit_total (>0 customer pays, <0 store refunds, 0 even)
                $table->decimal('net_amount', 10, 2)->default(0.00);
                $table->decimal('refunded_amount', 10, 2)->default(0.00);
                $table->decimal('additional_paid_amount', 10, 2)->default(0.00);
                $table->decimal('processing_fee', 10, 2)->default(0.00);

                $table->string('settlement_method', 30)->nullable(); // cash | card | original_payment | store_credit | none
                $table->unsignedBigInteger('return_shipping_label_id')->nullable()->index();
                $table->text('notes')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('order_return_items')) {
            Schema::create('order_return_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->index();
                $table->unsignedBigInteger('order_item_id')->index();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->unsignedBigInteger('sub_product_id')->nullable();
                $table->unsignedBigInteger('size_id')->nullable();
                $table->unsignedBigInteger('color_master_id')->nullable();

                $table->integer('quantity');
                $table->decimal('unit_price', 10, 2)->default(0.00);
                $table->decimal('prorated_discount', 10, 2)->default(0.00);
                $table->decimal('prorated_tax', 10, 2)->default(0.00);
                $table->decimal('refund_line_total', 10, 2)->default(0.00);

                $table->string('reason', 100)->nullable();
                $table->string('condition', 30)->default('good'); // good | damaged | defective
                $table->boolean('restock')->default(true);
                $table->timestamp('restocked_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_return_transactions')) {
            Schema::create('order_return_transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->index();
                $table->unsignedBigInteger('order_id')->index();

                $table->string('direction', 20)->index(); // refund_out | payment_in
                $table->unsignedBigInteger('payment_method_id')->nullable();
                $table->string('payment_method', 30)->index(); // cash | card | store_credit
                $table->decimal('amount', 10, 2)->default(0.00);
                $table->decimal('processing_fee', 10, 2)->default(0.00);
                $table->decimal('customer_cash', 10, 2)->default(0.00);
                $table->decimal('change_amount', 10, 2)->default(0.00);

                $table->string('card_type', 50)->nullable();
                $table->string('card_last_four', 10)->nullable();
                $table->string('gateway_transaction_id', 100)->nullable();
                $table->string('gateway_response_code', 30)->nullable();
                $table->boolean('is_merged_qb')->default(false);

                $table->unsignedBigInteger('processed_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_return_transactions');
        Schema::dropIfExists('order_return_items');
        Schema::dropIfExists('order_returns');
    }
};
