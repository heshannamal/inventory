<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Historical migration retained so already-deployed installations keep
    // their migration history. Direct login now uses users and the existing
    // cache only; fresh installs no longer create these optional tables.
    // Existing tables are intentionally left untouched to avoid data loss.
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
