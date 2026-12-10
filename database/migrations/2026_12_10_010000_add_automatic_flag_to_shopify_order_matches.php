<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shopify_order_matches', function (Blueprint $table) {
            $table->boolean('automatic')->default(false);
            $table->index(['store','automatic']);
        });

        // Identify previously automatic imports from their successful worker logs.
        DB::table('shopify_auto_sync_logs')->where('action','pos_order')->where('status','success')
            ->select('id','store','message')->chunkById(250,function ($logs) {
                foreach ($logs as $log) {
                    if (preg_match('/^(.+) imported as Encore #(\d+)$/D',$log->message,$matches)) {
                        DB::table('shopify_order_matches')->where('store',$log->store)
                            ->where('order_id',(int)$matches[2])->where('order_number',$matches[1])
                            ->update(['automatic'=>true]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('shopify_order_matches',function (Blueprint $table) {
            $table->dropIndex(['store','automatic']);
            $table->dropColumn('automatic');
        });
    }
};
