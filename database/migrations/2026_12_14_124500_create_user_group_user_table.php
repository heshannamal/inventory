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
        Schema::create('user_group_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('user_group_id');
            $table->timestamps();

            $table->unique(['user_id', 'user_group_id'], 'user_group_user_unique');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_group_id')->references('id')->on('user_groups')->onDelete('cascade');
        });

        // Backfill existing users.user_group_id assignments into the pivot table
        $now = now();
        $validGroupIds = DB::table('user_groups')->pluck('id')->all();

        if (!empty($validGroupIds)) {
            $existingUsers = DB::table('users')
                ->whereNotNull('user_group_id')
                ->whereIn('user_group_id', $validGroupIds)
                ->select('id', 'user_group_id')
                ->get();

            $rows = [];
            foreach ($existingUsers as $user) {
                $rows[] = [
                    'user_id' => $user->id,
                    'user_group_id' => (int) $user->user_group_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (!empty($rows)) {
                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table('user_group_user')->insertOrIgnore($chunk);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_group_user');
    }
};
