<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) نجعل account_id يقبل NULL بدل 0
        Schema::table('wa_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('account_id')
                ->nullable()
                ->default(null)
                ->change();
        });

        // 2) تحويل كل القيم القديمة = 0 إلى NULL
        DB::table('wa_groups')
            ->where('account_id', 0)
            ->update(['account_id' => null]);

        // 3) إزالة أي تكرار حالي لنفس (entity_id, account_id) قبل إنشاء الـ UNIQUE
        //    نترك أول صف كما هو، والباقي نخلي account_id = NULL
        DB::statement("
            WITH dups AS (
                SELECT
                    id,
                    entity_id,
                    account_id,
                    ROW_NUMBER() OVER (
                        PARTITION BY entity_id, account_id
                        ORDER BY id
                    ) AS rn
                FROM wa_groups
                WHERE account_id IS NOT NULL
            )
            UPDATE dups
            SET account_id = NULL
            WHERE rn > 1;
        ");

        // 4) إنشاء Filtered Unique Index:
        //    يمنع تكرار نفس الحساب داخل نفس الكيان،
        //    لكن يتطبق فقط لما يكون account_id NOT NULL
        DB::statement("
            CREATE UNIQUE NONCLUSTERED INDEX wa_groups_entity_account_unique
            ON wa_groups (entity_id, account_id)
            WHERE account_id IS NOT NULL;
        ");
    }

    public function down(): void
    {
        // 1) حذف الـ Index المفلتر
        DB::statement("
            DROP INDEX wa_groups_entity_account_unique ON wa_groups;
        ");

        // 2) إعادة NULL إلى 0 (اختياري – نرجع للوضع القديم)
        DB::table('wa_groups')
            ->whereNull('account_id')
            ->update(['account_id' => 0]);

        // 3) نجعل العمود غير قابل لـ NULL + default = 0 كما كان
        Schema::table('wa_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('account_id')
                ->default(0)
                ->nullable(false)
                ->change();
        });
    }
};
