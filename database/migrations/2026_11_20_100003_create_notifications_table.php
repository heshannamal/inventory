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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->unsignedBigInteger('notification_template_id')->nullable()->index();
            $table->string('target_notification_field', 191)->nullable()->index();
            $table->string('notification_title');
            $table->string('modal_title')->nullable();
            $table->longText('notification_message');
            $table->string('category', 191)->nullable()->index();
            $table->unsignedBigInteger('order_id')->nullable()->index();
            $table->unsignedBigInteger('inventory_order_id')->nullable()->index();
            $table->unsignedBigInteger('stock_adjustment_id')->nullable();
            $table->unsignedBigInteger('shipping_label_id')->nullable();
            $table->unsignedBigInteger('packing_slip_id')->nullable();
            $table->string('action_url')->nullable();
            $table->tinyInteger('action_status')->nullable()->comment('null=pending, 1=rejected, 2=confirmed');
            $table->tinyInteger('is_urgent')->default(0);
            $table->tinyInteger('is_read')->default(0)->index();
            $table->tinyInteger('is_mark')->default(0)->index();
            $table->tinyInteger('is_active')->default(1)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_active', 'is_read'], 'notif_user_active_read_idx');
            $table->index(['user_id', 'is_active', 'is_mark'], 'notif_user_active_mark_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
