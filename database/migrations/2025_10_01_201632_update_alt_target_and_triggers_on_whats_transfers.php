<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 0) احذف أي تريجرات موجودة على الجدول (بغض النظر عن أسمائها)
        $triggers = DB::select("
            SELECT TRIGGER_NAME
            FROM information_schema.TRIGGERS
            WHERE TRIGGER_SCHEMA = DATABASE()
              AND EVENT_OBJECT_TABLE = 'whats_transfers'
        ");
        foreach ($triggers as $t) {
            $name = str_replace('`','', $t->TRIGGER_NAME);
            DB::unprepared("DROP TRIGGER IF EXISTS `{$name}`;");
        }

        // 1) إعادة تسمية العمود مباشرة لتجنب أي UPDATE (التريجرات لا تُنفّذ على ALTER TABLE)
        if (Schema::hasColumn('whats_transfers', 'alt_entity_name') && !Schema::hasColumn('whats_transfers', 'alt_target')) {
            DB::statement("ALTER TABLE `whats_transfers` CHANGE `alt_entity_name` `alt_target` VARCHAR(191) NULL");
        } elseif (!Schema::hasColumn('whats_transfers', 'alt_target')) {
            // لو ما في العمودين، أنشئ الجديد
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->string('alt_target', 191)->nullable()->after('target');
            });
        }

        // 2) أنشئ تريجرات جديدة خفيفة — بدون إلزام alt_target إطلاقًا
        $body = <<<SQL
        BEGIN
            -- تنظيف نصوص قبل الفحص
            SET NEW.from_contact  = NULLIF(TRIM(NEW.from_contact), '');
            SET NEW.whats_account = NULLIF(TRIM(NEW.whats_account), '');
            SET NEW.currency      = NULLIF(TRIM(NEW.currency), '');
            SET NEW.rec_mobile    = NULLIF(TRIM(NEW.rec_mobile), '');
            SET NEW.alt_target    = NULLIF(TRIM(NEW.alt_target), '');

            -- المبلغ > 0
            IF NEW.amount IS NULL OR NEW.amount <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='المبلغ إجباري ويجب أن يكون أكبر من صفر';
            END IF;

            -- العملة إجبارية
            IF NEW.currency IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='العملة إجبارية';
            END IF;

            -- بيانات الحساب إجبارية
            IF NEW.from_contact IS NULL OR NEW.whats_account IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='بيانات الحساب (اسم حساب الواتس ورقم الواتس) إجبارية';
            END IF;

            -- رقم المستلم إجباري
            IF NEW.rec_mobile IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='رقم المستلم إجباري';
            END IF;

            -- ملاحظة: alt_target اختياري تمامًا
        END
        SQL;

        DB::unprepared("CREATE TRIGGER `bi_whats_transfers_validate` BEFORE INSERT ON `whats_transfers` FOR EACH ROW {$body}");
        DB::unprepared("CREATE TRIGGER `bu_whats_transfers_validate` BEFORE UPDATE ON `whats_transfers` FOR EACH ROW {$body}");
    }

    public function down(): void
    {
        // احذف التريجرات الحالية
        $triggers = DB::select("
            SELECT TRIGGER_NAME
            FROM information_schema.TRIGGERS
            WHERE TRIGGER_SCHEMA = DATABASE()
              AND EVENT_OBJECT_TABLE = 'whats_transfers'
        ");
        foreach ($triggers as $t) {
            $name = str_replace('`','', $t->TRIGGER_NAME);
            DB::unprepared("DROP TRIGGER IF EXISTS `{$name}`;");
        }

        // رجع اسم العمود القديم (اختياري)
        if (Schema::hasColumn('whats_transfers', 'alt_target') && !Schema::hasColumn('whats_transfers', 'alt_entity_name')) {
            DB::statement("ALTER TABLE `whats_transfers` CHANGE `alt_target` `alt_entity_name` VARCHAR(191) NULL");
        }
    }
};
