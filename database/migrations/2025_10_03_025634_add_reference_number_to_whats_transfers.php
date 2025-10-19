<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // المبلغ يصبح نص طويل (يقبل كلمات/أرقام)
            $table->text('amount')->change();

            // حقل مرجع الحوالة (نص/رقم اختياري)
            $table->string('reference_number', 191)->nullable()->after('message_type');
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->decimal('amount', 18, 3)->change();

            // حذف حقل المرجع
            $table->dropColumn('reference_number');
        });
    }
};

