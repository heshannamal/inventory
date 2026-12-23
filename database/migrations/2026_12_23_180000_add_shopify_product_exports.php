<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shopify_sync_settings', fn (Blueprint $table) => $table->unsignedBigInteger('export_start_id')->nullable());
        Schema::table('shopify_stock_matches', fn (Blueprint $table) => $table->unsignedBigInteger('outbound_start_id')->nullable());
        Schema::create('shopify_product_exports', function (Blueprint $table) {
            $table->id();
            $table->string('store',191);
            $table->unsignedBigInteger('sub_product_id');
            $table->json('plan');
            $table->timestamps();
            $table->unique(['store','sub_product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_product_exports');
        Schema::table('shopify_stock_matches', fn (Blueprint $table) => $table->dropColumn('outbound_start_id'));
        Schema::table('shopify_sync_settings', fn (Blueprint $table) => $table->dropColumn('export_start_id'));
    }
};
