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
        Schema::create('usps_shipment_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shipping_label_id');
            $table->string('status', 32)->default('draft');
            $table->string('recipient_first_name', 100)->nullable();
            $table->string('recipient_last_name', 100)->nullable();
            $table->string('recipient_street', 200)->nullable();
            $table->string('recipient_street2', 160)->nullable();
            $table->string('recipient_city', 100)->nullable();
            $table->string('recipient_state', 16)->nullable();
            $table->string('recipient_zip', 12)->nullable();
            $table->string('recipient_phone', 36)->nullable();
            $table->string('recipient_email', 190)->nullable();
            $table->string('recipient_country', 35)->default('US');
            $table->decimal('weight_lb', 10, 4)->nullable();
            $table->decimal('length_in', 8, 2)->default(14.00);
            $table->decimal('width_in', 8, 2)->default(12.00);
            $table->decimal('height_in', 8, 2)->default(4.00);
            $table->string('rate_indicator', 16)->default('SP');
            $table->string('processing_category', 32)->default('MACHINABLE');
            $table->string('destination_entry_facility_type', 32)->default('NONE');
            $table->date('mailing_date')->nullable();
            $table->boolean('suppress_postage')->default(true);
            $table->char('usps_label_request_uuid', 36)->nullable();
            $table->string('label_path', 255)->nullable();
            $table->decimal('actual_postage', 10, 2)->nullable();
            $table->longText('label_metadata')->nullable();
            $table->dateTime('label_created_at')->nullable();
            $table->unsignedTinyInteger('reprint_count')->default(0);
            $table->string('refund_dispute_id', 100)->nullable();
            $table->string('refund_status', 100)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();

            $table->unique('shipping_label_id', 'uq_usps_shipping_label');
            $table->index('status', 'ix_usps_label_status');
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
        Schema::dropIfExists('usps_shipment_profiles');
    }
};
