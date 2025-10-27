<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('wa_groups', function (Blueprint $table) {
            // عمود الموظف (مربوط بجدول entity_employees)
            if (! Schema::hasColumn('wa_groups', 'employee_id')) {
                $table->foreignId('employee_id')
                    ->nullable()
                    ->after('currency_id')       // عدّل المكان إذا لزم
                    ->constrained('entity_employees')
                    ->nullOnDelete();

                // فهارس للبحث/الفلترة
                $table->index(['entity_id', 'employee_id'], 'wa_groups_entity_employee_idx');
                $table->index('employee_id', 'wa_groups_employee_idx');
            }

            // عمود كافة المستخدمين
            if (! Schema::hasColumn('wa_groups', 'all_users')) {
                $table->boolean('all_users')
                    ->default(false)
                    ->after('employee_id');

                // فهارس مساعدة للبحث
                $table->index('all_users', 'wa_groups_all_users_idx');
                $table->index(['entity_id', 'all_users'], 'wa_groups_entity_allusers_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wa_groups', function (Blueprint $table) {
            // إزالة all_users
            if (Schema::hasColumn('wa_groups', 'all_users')) {
                $table->dropIndex('wa_groups_all_users_idx');
                $table->dropIndex('wa_groups_entity_allusers_idx');
                $table->dropColumn('all_users');
            }

            // إزالة employee_id + علاقته
            if (Schema::hasColumn('wa_groups', 'employee_id')) {
                $table->dropIndex('wa_groups_employee_idx');
                $table->dropIndex('wa_groups_entity_employee_idx');

                // Laravel 9+
                $table->dropConstrainedForeignId('employee_id');

                // لو إصدار قديم:
                // $table->dropForeign(['employee_id']);
                // $table->dropColumn('employee_id');
            }
        });
    }
};
