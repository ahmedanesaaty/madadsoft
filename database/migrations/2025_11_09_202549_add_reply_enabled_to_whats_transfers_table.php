<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->boolean('reply_enabled')
                  ->default(false)
                  ->comment('تشغيل الرد الآلي عند تحديث الحالة/النص')
                  ->after('quoted_id');
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->dropColumn('reply_enabled');
        });
    }
};
