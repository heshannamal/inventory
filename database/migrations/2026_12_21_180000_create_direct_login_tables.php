<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_identity_links', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 64);
            $table->string('external_customer_id', 128);
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['provider', 'external_customer_id']);
            $table->unique(['provider', 'user_id']);
        });

        Schema::create('direct_login_nonces', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 64);
            $table->string('nonce', 80);
            $table->timestamp('expires_at')->index();
            $table->unique(['provider', 'nonce']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direct_login_nonces');
        Schema::dropIfExists('customer_identity_links');
    }
};
