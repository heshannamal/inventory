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
        Schema::create('quickbook_records', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->string('payment_type')->nullable();
            $table->tinyInteger('is_refund')->default(0);
            $table->integer('record_id')->nullable();
            $table->timestamp('transaction_created_at')->nullable();
            $table->integer('customer_id')->nullable();
            $table->string('email')->nullable();
            $table->tinyInteger('send_later')->default(1);
            $table->date('receipt_date')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('ship_via')->nullable();
            $table->date('shipping_date')->nullable();
            $table->string('tracking_no')->nullable();
            $table->string('location')->nullable();
            $table->string('po_number')->nullable();
            $table->string('sales_rep')->nullable();
            $table->string('shipping_from')->nullable();
            $table->string('payment_method_id')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('deposit_account_id')->nullable();
            $table->longText('line_items')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('sales_receipt_id')->nullable();
            $table->tinyInteger('from_tsr_module')->default(0);
            $table->string('qb_doc_number')->nullable();
            $table->string('qb_sync_token')->nullable();
            $table->longText('qb_raw_response')->nullable();
            $table->tinyInteger('export_status')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quickbook_records');
    }
};
