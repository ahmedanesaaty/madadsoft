<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_accounts', function (Blueprint $table) {
            // عمود ربط بالحساب
            $table->unsignedBigInteger('account_id')->nullable()->after('entity_id');

            // مفتاح أجنبي اختياري (لو حاب تربطه)
            $table->foreign('account_id')
                ->references('id')
                ->on('tbl_accounts')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sms_accounts', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
            $table->dropColumn('account_id');
        });
    }
};
