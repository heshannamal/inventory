<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shopify_stock_matches', function (Blueprint $table) {
            $table->timestamp('initialized_at')->nullable();
            $table->integer('initial_quantity')->nullable();
            $table->unsignedBigInteger('initialized_by')->nullable();
            $table->timestamp('sync_requested_at')->nullable();
            $table->timestamp('paused_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shopify_stock_matches', function (Blueprint $table) {
            $table->dropColumn(['initialized_at', 'initial_quantity', 'initialized_by', 'sync_requested_at', 'paused_at']);
        });
    }
};
