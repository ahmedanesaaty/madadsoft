<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sms_accounts', function (Blueprint $table) {
            // مفعل/غير مفعل: 0 أو 1
            $table->boolean('active')
                ->default(true)
                ->after('account_name')
                ->comment('1=active, 0=inactive');

            // نوع العملية: 1 قبض، 2 توريد
            $table->tinyInteger('transfer_type')
                ->nullable()
                ->after('active')
                ->comment('1=قبض, 2=توريد');

            // ملاحظة حرة
            $table->text('note')
                ->nullable()
                ->after('transfer_type');

            // فهارس خفيفة للفرز/الفلترة
            $table->index('active', 'sms_accounts_active_idx');
            $table->index('transfer_type', 'sms_accounts_transfer_type_idx');
        });
    }

    public function down(): void
    {
        Schema::table('sms_accounts', function (Blueprint $table) {
            // احذف الفهارس قبل الأعمدة
            $table->dropIndex('sms_accounts_active_idx');
            $table->dropIndex('sms_accounts_transfer_type_idx');

            $table->dropColumn(['active', 'transfer_type', 'note']);
        });
    }
};
