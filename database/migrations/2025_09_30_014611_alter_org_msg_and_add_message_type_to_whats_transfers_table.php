<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // إضافة العمود message_type إن لم يكن موجود
        if (! Schema::hasColumn('whats_transfers', 'message_type')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->tinyInteger('message_type')->nullable();
            });
        }

        // تحويل org_msg إلى NVARCHAR(MAX) بطريقة آمنة على SQL Server
        if (Schema::hasTable('whats_transfers') && Schema::hasColumn('whats_transfers', 'org_msg')) {
            // إنشاء عمود مؤقت إن لم يكن موجود
            $existsNew = DB::select("
                SELECT 1 AS v
                FROM sys.columns
                WHERE object_id = OBJECT_ID(N'dbo.whats_transfers')
                  AND name = N'org_msg_new'
            ");
            if (empty($existsNew)) {
                DB::statement("ALTER TABLE dbo.whats_transfers ADD org_msg_new NVARCHAR(MAX) NULL;");
            }

            // نسخ البيانات ثم إسقاط القديم وإعادة التسمية
            DB::statement("UPDATE dbo.whats_transfers SET org_msg_new = CAST(org_msg AS NVARCHAR(MAX));");
            DB::statement("ALTER TABLE dbo.whats_transfers DROP COLUMN org_msg;");
            DB::statement("EXEC sp_rename 'dbo.whats_transfers.org_msg_new', 'org_msg', 'COLUMN';");
        }
    }

    public function down(): void
    {
        // إزالة message_type عند الرجوع إن وُجد
        if (Schema::hasColumn('whats_transfers', 'message_type')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('message_type');
            });
        }
        // لا نعيد نوع org_msg القديم
    }
};
