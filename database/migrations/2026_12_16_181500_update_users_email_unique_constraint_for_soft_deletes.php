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
        $driver = Schema::getConnection()->getDriverName();

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasIndex('users', 'users_email_unique')) {
                $table->dropUnique('users_email_unique');
            }

            if (!Schema::hasIndex('users', 'users_email_index')) {
                $table->index('email', 'users_email_index');
            }
        });

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'active_email')) {
                    $table->string('active_email')
                        ->nullable()
                        ->storedAs('CASE WHEN deleted_at IS NULL THEN email ELSE NULL END')
                        ->after('email');
                }

                if (!Schema::hasIndex('users', 'users_active_email_unique')) {
                    $table->unique('active_email', 'users_active_email_unique');
                }
            });
        } elseif (in_array($driver, ['sqlite', 'pgsql'], true)) {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS users_active_email_unique ON users (email) WHERE deleted_at IS NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasIndex('users', 'users_active_email_unique')) {
                    $table->dropUnique('users_active_email_unique');
                }

                if (Schema::hasColumn('users', 'active_email')) {
                    $table->dropColumn('active_email');
                }
            });
        } elseif (in_array($driver, ['sqlite', 'pgsql'], true)) {
            DB::statement('DROP INDEX IF EXISTS users_active_email_unique');
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasIndex('users', 'users_email_index')) {
                $table->dropIndex('users_email_index');
            }

            if (!Schema::hasIndex('users', 'users_email_unique')) {
                $table->unique('email', 'users_email_unique');
            }
        });
    }
};
