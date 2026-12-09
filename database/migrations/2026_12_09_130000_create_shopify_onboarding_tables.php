<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shopify_option_matches', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->string('kind', 20);
            $table->string('remote_value', 191);
            $table->unsignedBigInteger('local_id');
            $table->char('match_key', 64)->unique();
            $table->timestamps();
        });

        Schema::create('shopify_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('store', 191);
            $table->string('event_id', 191);
            $table->char('event_key', 64)->unique();
            $table->string('topic', 100);
            $table->string('status', 40)->default('pending');
            $table->string('order_gid', 100)->nullable();
            $table->longText('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_webhook_events');
        Schema::dropIfExists('shopify_option_matches');
    }
};
