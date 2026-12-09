<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shopify_sync_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('log_start_id')->nullable();
            // Existing ON preferences were saved before a worker existed.
        });
        \Illuminate\Support\Facades\DB::table('shopify_sync_settings')->update(['automatic_sync'=>false,'enabled_at'=>null]);
        Schema::create('shopify_auto_movements', function (Blueprint $table) {
            $table->id();
            $table->string('store',191);
            $table->unsignedBigInteger('stock_match_id');
            $table->unsignedBigInteger('transaction_log_id')->unique();
            $table->integer('delta');
            $table->string('status',30)->default('pending');
            $table->char('request_key',36)->unique();
            $table->json('request_data')->nullable();
            $table->timestamp('attempted_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
        Schema::create('shopify_auto_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('store',191);
            $table->string('action',40);
            $table->string('status',30);
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_auto_sync_logs');
        Schema::dropIfExists('shopify_auto_movements');
        Schema::table('shopify_sync_settings',fn (Blueprint $table)=>$table->dropColumn('log_start_id'));
    }
};
