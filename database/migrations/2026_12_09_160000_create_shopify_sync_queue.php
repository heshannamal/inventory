<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shopify_webhook_events', function (Blueprint $table) {
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('next_attempt_at')->nullable();
            $table->text('last_error')->nullable();
        });
        Schema::table('shopify_stock_matches', function (Blueprint $table) {
            $table->timestamp('outbound_enabled_at')->nullable();
        });
        Schema::create('shopify_inventory_sync_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->unsignedBigInteger('stock_match_id');
            $table->unsignedBigInteger('transaction_log_id')->unique();
            $table->integer('delta');
            $table->char('idempotency_key', 64)->unique();
            $table->string('status', 30)->default('pending');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('next_attempt_at')->nullable();
            $table->timestamp('first_attempt_at')->nullable();
            $table->text('last_error')->nullable();
            $table->json('request_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_inventory_sync_jobs');
        Schema::table('shopify_stock_matches', fn (Blueprint $table) => $table->dropColumn('outbound_enabled_at'));
        Schema::table('shopify_webhook_events', fn (Blueprint $table) => $table->dropColumn(['attempts', 'next_attempt_at', 'last_error']));
    }
};
