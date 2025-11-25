<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wa_groups', function (Blueprint $table) {

            $table->unsignedBigInteger('account_id')
                ->default(0)
                ->after('account_name'); // بعد اسم الحساب النصي
        });
    }

    public function down(): void
    {
        Schema::table('wa_groups', function (Blueprint $table) {
            $table->dropColumn('account_id');
        });
    }
};
