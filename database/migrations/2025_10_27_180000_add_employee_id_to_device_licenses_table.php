<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('device_licenses', function (Blueprint $table) {
            // أضف العمود إن لم يكن موجودًا
            if (! Schema::hasColumn('device_licenses', 'employee_id')) {
                $table->unsignedBigInteger('employee_id')->nullable()->after('account_id');

                // FK على جدول الموظفين
                $table->foreign('employee_id')
                    ->references('id')->on('entity_employees')
                    ->cascadeOnUpdate()
                    ->nullOnDelete(); // حذف الموظف = يجعل القيمة NULL
            }
        });
    }

    public function down(): void
    {
        Schema::table('device_licenses', function (Blueprint $table) {
            if (Schema::hasColumn('device_licenses', 'employee_id')) {
                // لازم نفك المفتاح الأجنبي قبل الحذف
                $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            }
        });
    }
};
