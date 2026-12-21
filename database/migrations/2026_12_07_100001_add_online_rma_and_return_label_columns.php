<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shipping_labels')) {
            Schema::table('shipping_labels', function (Blueprint $table) {
                if (!Schema::hasColumn('shipping_labels', 'direction')) {
                    $table->string('direction', 20)->default('outbound')->after('order_no');
                }
                if (!Schema::hasColumn('shipping_labels', 'order_return_id')) {
                    $table->unsignedBigInteger('order_return_id')->nullable()->after('direction');
                }
            });

            Schema::table('shipping_labels', function (Blueprint $table) {
                $table->index(['order_id', 'direction'], 'shipping_labels_order_direction_idx');
                $table->index('order_return_id', 'shipping_labels_order_return_id_idx');
            });
        }

        if (Schema::hasTable('order_returns')) {
            Schema::table('order_returns', function (Blueprint $table) {
                if (!Schema::hasColumn('order_returns', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable()->after('status');
                }
                if (!Schema::hasColumn('order_returns', 'approved_by')) {
                    $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
                }
                if (!Schema::hasColumn('order_returns', 'rejected_at')) {
                    $table->timestamp('rejected_at')->nullable()->after('approved_by');
                }
                if (!Schema::hasColumn('order_returns', 'rejection_reason')) {
                    $table->string('rejection_reason', 500)->nullable()->after('rejected_at');
                }
                if (!Schema::hasColumn('order_returns', 'received_at')) {
                    $table->timestamp('received_at')->nullable()->after('rejection_reason');
                }
                if (!Schema::hasColumn('order_returns', 'received_by')) {
                    $table->unsignedBigInteger('received_by')->nullable()->after('received_at');
                }
                if (!Schema::hasColumn('order_returns', 'inspected_at')) {
                    $table->timestamp('inspected_at')->nullable()->after('received_by');
                }
                if (!Schema::hasColumn('order_returns', 'customer_notes')) {
                    $table->text('customer_notes')->nullable()->after('notes');
                }
                if (!Schema::hasColumn('order_returns', 'admin_notes')) {
                    $table->text('admin_notes')->nullable()->after('customer_notes');
                }
                if (!Schema::hasColumn('order_returns', 'return_shipping_fee')) {
                    $table->decimal('return_shipping_fee', 10, 2)->default(0.00)->after('return_shipping_label_id');
                }
                if (!Schema::hasColumn('order_returns', 'tracking_number')) {
                    $table->string('tracking_number', 100)->nullable()->after('return_shipping_fee');
                }
                if (!Schema::hasColumn('order_returns', 'carrier')) {
                    $table->string('carrier', 50)->nullable()->after('tracking_number');
                }
            });
        }

        if (Schema::hasTable('order_return_items')) {
            Schema::table('order_return_items', function (Blueprint $table) {
                if (!Schema::hasColumn('order_return_items', 'inspected_quantity')) {
                    $table->unsignedInteger('inspected_quantity')->nullable()->after('quantity');
                }
                if (!Schema::hasColumn('order_return_items', 'inspection_notes')) {
                    $table->string('inspection_notes', 500)->nullable()->after('condition');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_return_items')) {
            Schema::table('order_return_items', function (Blueprint $table) {
                $drop = [];
                foreach (['inspected_quantity', 'inspection_notes'] as $col) {
                    if (Schema::hasColumn('order_return_items', $col)) {
                        $drop[] = $col;
                    }
                }
                if (!empty($drop)) {
                    $table->dropColumn($drop);
                }
            });
        }

        if (Schema::hasTable('order_returns')) {
            Schema::table('order_returns', function (Blueprint $table) {
                $cols = [
                    'approved_at', 'approved_by', 'rejected_at', 'rejection_reason',
                    'received_at', 'received_by', 'inspected_at',
                    'customer_notes', 'admin_notes',
                    'return_shipping_fee', 'tracking_number', 'carrier',
                ];
                $drop = array_values(array_filter($cols, fn ($c) => Schema::hasColumn('order_returns', $c)));
                if (!empty($drop)) {
                    $table->dropColumn($drop);
                }
            });
        }

        if (Schema::hasTable('shipping_labels')) {
            Schema::table('shipping_labels', function (Blueprint $table) {
                try {
                    $table->dropIndex('shipping_labels_order_direction_idx');
                } catch (\Throwable $e) {
                }
                try {
                    $table->dropIndex('shipping_labels_order_return_id_idx');
                } catch (\Throwable $e) {
                }

                $drop = [];
                foreach (['direction', 'order_return_id'] as $col) {
                    if (Schema::hasColumn('shipping_labels', $col)) {
                        $drop[] = $col;
                    }
                }
                if (!empty($drop)) {
                    $table->dropColumn($drop);
                }
            });
        }
    }
};
