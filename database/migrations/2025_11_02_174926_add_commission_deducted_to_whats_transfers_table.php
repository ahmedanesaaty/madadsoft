<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('whats_transfers', 'commission_deducted')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                // 0 = صافي (بدون خصم), 1 = تم خصم عمولة التحويل
                $table->boolean('commission_deducted')
                    ->default(false)
                    ->comment('0=net,1=commission deducted');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('whats_transfers', 'commission_deducted')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('commission_deducted');
            });
        }
    }
};
