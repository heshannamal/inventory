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
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('template_key', 191)->unique();
            $table->string('function_name');
            $table->string('controller');
            $table->string('title');
            $table->string('modal_title')->nullable();
            $table->longText('notification_body')->nullable();
            $table->longText('modal_footer')->nullable();
            $table->string('confirm_route')->nullable();
            $table->string('reject_route')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('is_active')->default(1)->comment('0=inactive, 1=active');
            $table->tinyInteger('notify_inventory_users')->default(0)->comment('1=notify active users of related inventory type');
            $table->tinyInteger('notify_order_user')->default(0)->comment('1=notify system user linked to order/action');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
    }
};
