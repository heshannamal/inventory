<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_return_proofs')) {
            Schema::create('order_return_proofs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->index();
                $table->unsignedBigInteger('uploaded_by')->nullable()->index();
                $table->string('original_name', 255);
                $table->string('mime_type', 100);
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('disk', 40)->default('local');
                $table->string('path', 500);
                $table->string('caption', 255)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_return_proofs');
    }
};
