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
        Schema::create('product_display_details', function (Blueprint $table) {
            $table->id();
            $table->integer('sub_product_id');
            $table->integer('inventory_type_id');
            $table->string('product_name')->nullable();
            $table->string('product_main_image')->nullable();
            $table->string('product_sub_image_1')->nullable();
            $table->string('product_sub_image_2')->nullable();
            $table->string('product_sub_image_3')->nullable();
            $table->decimal('product_price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_display_details');
    }
};
