<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('whats_transfers', 'commission_amount')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                // مبلغ عمولة التحويل (0 = لا توجد عمولة)
                // نستخدم دقة عالية وتناسق 3 منازل مثل amount
                $table->decimal('commission_amount', 18, 3)
                    ->default(0)
                    ->comment('commission amount deducted');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('whats_transfers', 'commission_amount')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('commission_amount');
            });
        }
    }
};
