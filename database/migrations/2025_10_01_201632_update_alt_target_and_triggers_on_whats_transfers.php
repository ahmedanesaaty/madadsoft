<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 0) حذف أي تريغرات موجودة على الجدول (بغض النظر عن الأسماء) — SQL Server
        DB::unprepared(<<<'SQL'
        DECLARE @trg SYSNAME, @schema SYSNAME, @full NVARCHAR(400);
        DECLARE cur CURSOR FOR
            SELECT o.name AS trigger_name, SCHEMA_NAME(o.schema_id) AS schema_name
            FROM sys.triggers t
            JOIN sys.objects o ON o.object_id = t.object_id
            WHERE t.parent_id = OBJECT_ID(N'dbo.whats_transfers');
        OPEN cur;
        FETCH NEXT FROM cur INTO @trg, @schema;
        WHILE @@FETCH_STATUS = 0
        BEGIN
            SET @full = QUOTENAME(@schema) + N'.' + QUOTENAME(@trg);
            EXEC (N'DROP TRIGGER ' + @full + N';');
            FETCH NEXT FROM cur INTO @trg, @schema;
        END
        CLOSE cur;
        DEALLOCATE cur;
        SQL);

        // 1) إعادة التسمية أو الإضافة للعمود alt_target
        DB::unprepared(<<<'SQL'
        IF COL_LENGTH('dbo.whats_transfers','alt_entity_name') IS NOT NULL
           AND COL_LENGTH('dbo.whats_transfers','alt_target') IS NULL
        BEGIN
            EXEC sp_rename 'dbo.whats_transfers.alt_entity_name', 'alt_target', 'COLUMN';
        END
        ELSE IF COL_LENGTH('dbo.whats_transfers','alt_target') IS NULL
        BEGIN
            ALTER TABLE dbo.whats_transfers ADD alt_target NVARCHAR(191) NULL;
        END
        SQL);

        // 2) إنشاء تريغرات تحقق AFTER (تفشل وتُلغي العملية لو القيم غير صحيحة)
        DB::unprepared(<<<'SQL'
        CREATE TRIGGER dbo.trg_whats_transfers_val_ins
        ON dbo.whats_transfers
        AFTER INSERT
        AS
        BEGIN
            SET NOCOUNT ON;
            IF EXISTS (
                SELECT 1
                FROM inserted i
                WHERE (i.amount IS NULL OR i.amount <= 0)
                   OR (i.currency IS NULL OR LTRIM(RTRIM(i.currency)) = '')
                   OR (i.from_contact IS NULL OR LTRIM(RTRIM(i.from_contact)) = '')
                   OR (i.whats_account IS NULL OR LTRIM(RTRIM(i.whats_account)) = '')
                   OR (i.rec_mobile IS NULL OR LTRIM(RTRIM(i.rec_mobile)) = '')
            )
            BEGIN
                THROW 50000, N'Validation failed: amount>0, currency, from_contact, whats_account, rec_mobile are required.', 1;
            END
        END;
        SQL);

        DB::unprepared(<<<'SQL'
        CREATE TRIGGER dbo.trg_whats_transfers_val_upd
        ON dbo.whats_transfers
        AFTER UPDATE
        AS
        BEGIN
            SET NOCOUNT ON;
            IF EXISTS (
                SELECT 1
                FROM inserted i
                WHERE (i.amount IS NULL OR i.amount <= 0)
                   OR (i.currency IS NULL OR LTRIM(RTRIM(i.currency)) = '')
                   OR (i.from_contact IS NULL OR LTRIM(RTRIM(i.from_contact)) = '')
                   OR (i.whats_account IS NULL OR LTRIM(RTRIM(i.whats_account)) = '')
                   OR (i.rec_mobile IS NULL OR LTRIM(RTRIM(i.rec_mobile)) = '')
            )
            BEGIN
                THROW 50001, N'Validation failed on update: amount>0, currency, from_contact, whats_account, rec_mobile are required.', 1;
            END
        END;
        SQL);
    }

    public function down(): void
    {
        // حذف التريغرات التي أنشأناها
        DB::unprepared(<<<'SQL'
        IF OBJECT_ID(N'dbo.trg_whats_transfers_val_ins', N'TR') IS NOT NULL
            DROP TRIGGER dbo.trg_whats_transfers_val_ins;
        IF OBJECT_ID(N'dbo.trg_whats_transfers_val_upd', N'TR') IS NOT NULL
            DROP TRIGGER dbo.trg_whats_transfers_val_upd;
        SQL);

        // إعادة الاسم إلى alt_entity_name إن كان alt_target موجودًا والقديم غير موجود
        DB::unprepared(<<<'SQL'
        IF COL_LENGTH('dbo.whats_transfers','alt_target') IS NOT NULL
           AND COL_LENGTH('dbo.whats_transfers','alt_entity_name') IS NULL
        BEGIN
            EXEC sp_rename 'dbo.whats_transfers.alt_target', 'alt_entity_name', 'COLUMN';
        END
        SQL);
    }
};
