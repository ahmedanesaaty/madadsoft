<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1) إضافة message_type إن لم يكن موجودًا
        if (!Schema::hasColumn('whats_transfers', 'message_type')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->tinyInteger('message_type')
                    ->unsigned()
                    ->nullable()
                    ->after('org_msg')
                    ->comment('1=whatsapp, 2=android, 3=windows');
            });
        }

        // 2) ضمان أن org_msg من نوع LONGTEXT بطريقة آمنة بدون تغيير الترميز
        if (!Schema::hasColumn('whats_transfers', 'org_msg_new')) {
            // عمود مؤقت
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->longText('org_msg_new')->nullable()->after('org_msg');
            });

            // نسخ القيم كما هي لتجنب مشاكل الترميز
            DB::statement("UPDATE whats_transfers SET org_msg_new = org_msg");

            // حذف القديم ثم إنشاء org_msg كـ LONGTEXT
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('org_msg');
            });

            Schema::table('whats_transfers', function (Blueprint $table) {
                // نضعه بعد note للمحافظة على الترتيب المنطقي
                $table->longText('org_msg')->nullable()->after('note');
            });

            // إعادة القيم ثم إزالة المؤقت
            DB::statement("UPDATE whats_transfers SET org_msg = org_msg_new");

            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('org_msg_new');
            });
        }

        // 3) إضافة فهرس FULLTEXT إن لم يكن موجودًا (تجاهل الخطأ إذا غير مدعوم)
        $hasIndex = collect(DB::select("SHOW INDEX FROM whats_transfers WHERE Key_name = 'ft_org_msg'"))->isNotEmpty();
        if (! $hasIndex) {
            try {
                DB::statement("ALTER TABLE whats_transfers ADD FULLTEXT `ft_org_msg` (`org_msg`)");
            } catch (\Throwable $e) {
                // تجاهل إذا لم يدعم الإصدار/المحرّك
            }
        }
    }

    public function down(): void
    {
        // إزالة الفهرس إن وُجد
        try {
            DB::statement("ALTER TABLE whats_transfers DROP INDEX `ft_org_msg`");
        } catch (\Throwable $e) {
            // تجاهل
        }

        if (Schema::hasColumn('whats_transfers', 'message_type')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('message_type');
            });
        }

    }
};
