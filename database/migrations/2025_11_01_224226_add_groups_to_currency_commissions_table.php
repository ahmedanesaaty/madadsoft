<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('currency_commissions', function (Blueprint $table) {
            $table->boolean('all_groups')->default(false)->after('is_active');

            // المجموعة: 0 = كافة المجموعات
            $table->unsignedBigInteger('group_id')->default(0)->after('all_groups')->index();

            // (اختياري) من الذي أنشأ السجل
            $table->unsignedBigInteger('created_by')->nullable()->after('group_id')->index();

            // فهرس عملي سريع حسب نمط الاستعلامات
            $table->index(['entity_id', 'group_id', 'transfer_type', 'currency_id'], 'cc_entity_group_type_currency_idx');
        });
    }

    public function down(): void
    {
        Schema::table('currency_commissions', function (Blueprint $table) {
            $table->dropIndex('cc_entity_group_type_currency_idx');
            $table->dropColumn(['all_groups', 'group_id', 'created_by']);
        });
    }
};
