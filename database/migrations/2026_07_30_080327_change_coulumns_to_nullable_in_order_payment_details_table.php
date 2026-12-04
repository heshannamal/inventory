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
            $table->string('card_holder_name')->nullable()->change();
            $table->string('card_number')->nullable()->change();
            $table->string('card_last_four_digit')->nullable()->change();
            $table->string('card_expiry_month')->nullable()->change();
            $table->string('card_expiry_year')->nullable()->change();
            $table->string('card_csv')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_payment_details', function (Blueprint $table) {
            //
        });
    }
};
