<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shopify_stock_matches',fn (Blueprint $table)=>$table->json('manual_sync_plan')->nullable());
    }

    public function down(): void
    {
        Schema::table('shopify_stock_matches',fn (Blueprint $table)=>$table->dropColumn('manual_sync_plan'));
    }
};
