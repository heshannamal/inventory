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
        Schema::create('usps_label_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shipping_label_id');
            $table->char('request_uuid', 36);
            $table->string('label_type', 16)->default('outbound');
            $table->string('state', 32)->default('submitting');
            $table->string('tracking_number', 60)->nullable();
            $table->string('error_code', 40)->nullable();
            $table->string('error_message', 400)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable();

            $table->unique('request_uuid', 'uq_usps_attempt_uuid');
            $table->index(['shipping_label_id', 'created_at'], 'ix_usps_attempt_shipping_label');
            $table->foreign('shipping_label_id')
                ->references('id')
                ->on('shipping_labels')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usps_label_attempts');
    }
};
