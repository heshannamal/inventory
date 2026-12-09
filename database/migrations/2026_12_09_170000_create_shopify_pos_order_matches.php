<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shopify_order_matches', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->string('order_gid', 100);
            $table->char('source_key', 64)->unique();
            $table->unsignedBigInteger('order_id')->unique();
            $table->string('order_number', 100);
            $table->timestamp('shopify_created_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_order_matches');
    }
};
