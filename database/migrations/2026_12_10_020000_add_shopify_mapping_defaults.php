<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shopify_product_matches', function (Blueprint $table) {
            $table->unsignedBigInteger('default_inventory_type_id')->nullable();
            $table->unsignedBigInteger('default_color_master_id')->nullable();
        });
        Schema::create('shopify_size_matches', function (Blueprint $table) {
            $table->id();
            $table->string('store',191);
            $table->string('shopify_size',255);
            $table->char('source_key',64)->unique();
            $table->unsignedBigInteger('size_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_size_matches');
        Schema::table('shopify_product_matches', function (Blueprint $table) {
            $table->dropColumn(['default_inventory_type_id','default_color_master_id']);
        });
    }
};
