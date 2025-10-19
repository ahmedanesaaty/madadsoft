<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (! Schema::hasColumn('whats_transfers', 'robot_result_message')) {
                // نص مفتوح لسبب الرفض، بعد الرسالة الأصلية (org_msg) مباشرة
                $table->text('robot_result_message')->nullable()->after('org_msg');
            }
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (Schema::hasColumn('whats_transfers', 'robot_result_message')) {
                $table->dropColumn('robot_result_message');
            }
        });
    }
};
