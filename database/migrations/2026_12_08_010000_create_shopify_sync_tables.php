<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shopify_product_matches', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->string('product_gid', 100);
            $table->unsignedBigInteger('sub_product_id');
            $table->unsignedBigInteger('sales_channel_id')->nullable();
            $table->char('source_key', 64)->unique();
            $table->timestamps();
        });
        Schema::create('shopify_stock_matches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_match_id');
            $table->string('variant_gid', 100);
            $table->string('location_gid', 100);
            $table->unsignedBigInteger('inventory_type_id');
            $table->unsignedBigInteger('size_id');
            $table->unsignedBigInteger('color_master_id')->nullable();
            $table->char('source_key', 64)->unique();
            $table->char('target_key', 64)->unique();
            $table->timestamps();
        });
        Schema::create('shopify_sync_activities', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->string('action', 60);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('description');
            $table->json('details')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('shopify_sync_activities');
        Schema::dropIfExists('shopify_stock_matches');
        Schema::dropIfExists('shopify_product_matches');
    }
};
