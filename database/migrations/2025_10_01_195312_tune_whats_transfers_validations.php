<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (! Schema::hasColumn('whats_transfers', 'sender_mobile')) {
                $table->string('sender_mobile', 32)->nullable()->after('sender_name');
            }
            if (! Schema::hasColumn('whats_transfers', 'alt_entity_name')) {
                $table->string('alt_entity_name', 191)->nullable()->after('target');
            }
        });

        // نجعل alt_entity_name قابلة لأن تكون NULL (بدون doctrine/dbal)
        try {
            DB::statement("ALTER TABLE whats_transfers MODIFY alt_entity_name VARCHAR(191) NULL");
        } catch (\Throwable $e) {
            // تجاهل لو كانت بالفعل NULL
        }

        // (1) إسقاط أي تريجرات قديمة تفرض alt_entity_name أو تريجرات بنفس الأسماء
        try {
            $triggers = DB::select("SHOW TRIGGERS WHERE `Table` = 'whats_transfers'");
            foreach ($triggers as $tr) {
                $name = $tr->Trigger ?? $tr->trigger ?? null;
                $stmt = $tr->Statement ?? $tr->statement ?? '';
                if (! $name) continue;

                // نحذف أي تريجر يذكر alt_entity_name أو الأسماء القياسية السابقة
                if (stripos($stmt, 'alt_entity_name') !== false
                    || in_array($name, [
                        'bi_whats_transfers_validate',
                        'bu_whats_transfers_validate',
                        'whats_transfers_bi_require_rec_mobile',
                        'whats_transfers_bu_require_rec_mobile',
                        'whats_transfers_bi_validate',
                        'whats_transfers_bu_validate',
                    ], true)
                ) {
                    DB::unprepared("DROP TRIGGER IF EXISTS `{$name}`");
                }
            }
        } catch (\Throwable $e) {
            // تجاهل
        }

        // احتياط: إسقاط بالأسماء المتوقعة
        DB::unprepared("DROP TRIGGER IF EXISTS `whats_transfers_bi_validate`");
        DB::unprepared("DROP TRIGGER IF EXISTS `whats_transfers_bu_validate`");

        // (2) إنشاء تريجرين آمنين: يشترطان rec_name (رباعي) و rec_mobile فقط،
        // مع الشروط العامة (amount/currency/from_contact/whats_account)
        $body = <<<'SQL'
BEGIN
    DECLARE n TEXT;
    DECLARE wc INT;

    -- تطبيع الحقول: تحويل الفراغات إلى NULL
    SET NEW.from_contact     = NULLIF(TRIM(NEW.from_contact), '');
    SET NEW.whats_account    = NULLIF(TRIM(NEW.whats_account), '');
    SET NEW.sender_name      = NULLIF(TRIM(NEW.sender_name), '');
    SET NEW.sender_mobile    = NULLIF(TRIM(NEW.sender_mobile), '');
    SET NEW.rec_name         = NULLIF(TRIM(NEW.rec_name), '');
    SET NEW.rec_mobile       = NULLIF(TRIM(NEW.rec_mobile), '');
    SET NEW.currency         = NULLIF(TRIM(NEW.currency), '');
    SET NEW.alt_entity_name  = NULLIF(TRIM(NEW.alt_entity_name), '');

    -- (أ) المبلغ > 0
    IF NEW.amount IS NULL OR NEW.amount <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'المبلغ إجباري ويجب أن يكون أكبر من صفر';
    END IF;

    -- (ب) العملة موجودة
    IF NEW.currency IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'العملة إجبارية';
    END IF;

    -- (ج) بيانات الحساب
    IF NEW.from_contact IS NULL OR NEW.whats_account IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'بيانات الحساب (from_contact و whats_account) إجبارية';
    END IF;

    -- (د) رقم المستلم إجباري
    IF NEW.rec_mobile IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'رقم المستلم إجباري';
    END IF;

    -- (هـ) اسم المستلم رباعي (≥ 4 كلمات)
    SET n = COALESCE(NEW.rec_name, '');
    SET n = TRIM(n);
    -- تقليص المسافات المكررة
    WHILE INSTR(n, '  ') > 0 DO
        SET n = REPLACE(n, '  ', ' ');
    END WHILE;
    IF n = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'اسم المستلم إجباري';
    END IF;
    SET wc = LENGTH(n) - LENGTH(REPLACE(n, ' ', '')) + 1;
    IF wc < 4 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'اسم المستلم يجب أن يكون رباعياً على الأقل';
    END IF;

    -- ملاحظة:
    -- alt_entity_name اختياري عمداً (لا شرط هنا)
    -- sender_mobile اختياري عمداً (لا شرط هنا)
END
SQL;

        DB::unprepared("CREATE TRIGGER `whats_transfers_bi_validate` BEFORE INSERT ON `whats_transfers` FOR EACH ROW {$body}");
        DB::unprepared("CREATE TRIGGER `whats_transfers_bu_validate` BEFORE UPDATE ON `whats_transfers` FOR EACH ROW {$body}");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS `whats_transfers_bi_validate`");
        DB::unprepared("DROP TRIGGER IF EXISTS `whats_transfers_bu_validate`");

        // لا نعيد أي تريجر قديم كان يفرض alt_entity_name
        // ولا نحذف الأعمدة حفاظاً على البيانات
    }
};
