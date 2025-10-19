<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (! Schema::hasColumn('tbltargat', 'wa_group_id')) {
                $table->unsignedBigInteger('wa_group_id')->nullable()->after('entity_id');
                $table->index('wa_group_id', 'tbltargat_wa_group_id_idx');
            }

            if (! Schema::hasColumn('tbltargat', 'amount')) {
                $table->decimal('amount', 18, 3)->nullable()->after('operation_type');
            }

            if (Schema::hasColumn('tbltargat', 'targatname')) {
                $table->string('targatname', 255)->nullable()->change();
            }

            if (Schema::hasColumn('tbltargat', 'currency')) {
                $table->string('currency', 20)->nullable()->change();
            }
        });

        // FK آمن (يتجاهل الخطأ لو كان مضاف مسبقًا)
        Schema::table('tbltargat', function (Blueprint $table) {
            try {
                $table->foreign('wa_group_id', 'tbltargat_wa_group_id_fk')
                    ->references('id')->on('wa_groups')
                    ->nullOnDelete(); // لو انحذفت المجموعة نخلي القيمة NULL
            } catch (\Throwable $e) {
                // تجاهل إن كان موجود
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            try {
                $table->dropForeign('tbltargat_wa_group_id_fk');
            } catch (\Throwable $e) {}

            if (Schema::hasColumn('tbltargat', 'wa_group_id')) {
                $table->dropIndex('tbltargat_wa_group_id_idx');
                $table->dropColumn('wa_group_id');
            }

            if (Schema::hasColumn('tbltargat', 'amount')) {
                $table->dropColumn('amount');
            }
        });
    }
};
