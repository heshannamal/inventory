<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_source', 30)->nullable();
            $table->string('external_order_number', 100)->nullable();
            $table->char('external_order_key', 64)->nullable()->unique();
        });
        Schema::create('shopify_order_matches', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->string('order_gid', 100);
            $table->char('source_key', 64)->unique();
            $table->unsignedBigInteger('order_id')->unique();
            $table->timestamp('shopify_created_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_order_matches');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['external_order_key']);
            $table->dropColumn(['order_source', 'external_order_number', 'external_order_key']);
        });
    }
};
