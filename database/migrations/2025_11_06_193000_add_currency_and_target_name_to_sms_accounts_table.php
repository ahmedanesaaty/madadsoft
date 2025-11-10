<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sms_accounts', function (Blueprint $table) {
            // 0 = كافة العملات
            $table->unsignedBigInteger('currency_id')
                ->default(0)
                ->index()
                ->comment('0 = كافة العملات');

            // اسم الجهة/التركيد نيم
            $table->string('target_name', 191)
                ->nullable()
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('sms_accounts', function (Blueprint $table) {
            $table->dropColumn(['currency_id', 'target_name']);
        });
    }
};
