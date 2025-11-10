<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // عمود الزر: 0=بدون خصم عمولة، 1=تم خصم عمولة
            $table->boolean('commission_deducted')
                ->default(0)
                ->after('message_type'); // ضعها بعد message_type (عدّل الموضع إن شئت)
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->dropColumn('commission_deducted');
        });
    }
};
