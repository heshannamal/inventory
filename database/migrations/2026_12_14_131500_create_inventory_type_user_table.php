<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_type_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('inventory_type_id');
            $table->timestamps();

            $table->unique(['user_id', 'inventory_type_id'], 'inventory_type_user_unique');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('inventory_type_id')->references('id')->on('inventory_types')->onDelete('cascade');
        });

        // Allow users.inventory_id to be nullable (default 0) while remaining synced as primary inventory ID
        Schema::table('users', function (Blueprint $table) {
            $table->integer('inventory_id')->nullable()->default(0)->change();
        });

        // Backfill existing users.inventory_id assignments into the pivot table
        $now = now();
        $validInventoryIds = DB::table('inventory_types')->pluck('id')->all();

        if (!empty($validInventoryIds)) {
            $existingUsers = DB::table('users')
                ->whereNotNull('inventory_id')
                ->where('inventory_id', '>', 0)
                ->whereIn('inventory_id', $validInventoryIds)
                ->select('id', 'inventory_id')
                ->get();

            $rows = [];
            foreach ($existingUsers as $user) {
                $rows[] = [
                    'user_id' => $user->id,
                    'inventory_type_id' => (int) $user->inventory_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (!empty($rows)) {
                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table('inventory_type_user')->insertOrIgnore($chunk);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_type_user');
    }
};
