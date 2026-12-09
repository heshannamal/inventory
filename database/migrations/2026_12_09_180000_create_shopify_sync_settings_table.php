<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shopify_sync_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store',191)->unique();
            $table->boolean('automatic_sync')->default(false);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamp('enabled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_sync_settings');
    }
};
