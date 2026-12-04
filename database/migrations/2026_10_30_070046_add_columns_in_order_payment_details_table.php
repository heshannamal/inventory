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
        Schema::table('order_payment_details', function (Blueprint $table) {
            
            $table->integer('payment_method_id')->after('order_billing_detail_id');
            $table->tinyInteger('is_merged_qb')->default(0)->after('transaction_response_code');
            $table->integer('card_type_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_payment_details', function (Blueprint $table) {
            $table->dropColumn('payment_method_id');
            $table->dropColumn('is_merged_qb');
        });
    }
};
