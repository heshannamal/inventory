<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('daily_balances', function (Blueprint $table) {
            if (!Schema::hasColumn('daily_balances', 'opened_by')) {
                $table->integer('opened_by')->nullable()->after('opened_at');
            }
            if (!Schema::hasColumn('daily_balances', 'opened_authorized_by')) {
                $table->integer('opened_authorized_by')->nullable()->after('opened_by');
            }
            if (!Schema::hasColumn('daily_balances', 'closed_by')) {
                $table->integer('closed_by')->nullable()->after('closed_at');
            }
            if (!Schema::hasColumn('daily_balances', 'closed_authorized_by')) {
                $table->integer('closed_authorized_by')->nullable()->after('closed_by');
            }
            if (!Schema::hasColumn('daily_balances', 'closing_notes')) {
                $table->text('closing_notes')->nullable()->after('closed_authorized_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_balances', function (Blueprint $table) {
            $columns = array_filter([
                'opened_by',
                'opened_authorized_by',
                'closed_by',
                'closed_authorized_by',
                'closing_notes',
            ], fn ($col) => Schema::hasColumn('daily_balances', $col));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
