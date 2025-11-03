<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_role_pivot', function (Blueprint $table) {
            $table->bigIncrements('id');

            // أعمدة الربط
            $table->unsignedBigInteger('employee_id');      // معرّف الموظف
            $table->unsignedBigInteger('employee_role_id'); // معرّف الدور
            $table->unsignedBigInteger('assigned_by')->nullable(); // من عيّن الدور (حساب)، تُصبح NULL عند حذف الحساب
            $table->timestamp('assigned_at')->useCurrent(); // تاريخ التعيين

            // قيود التفرّد: كل موظف لا يأخذ نفس الدور مرتين
            $table->unique(['employee_id', 'employee_role_id'], 'unique_employee_role');

            // فهارس لتحسين الاستعلام
            $table->index('employee_id');
            $table->index('employee_role_id');
            $table->index('assigned_by');

            // المفاتيح الأجنبية — بدون CASCADE لتجنّب multiple cascade paths في SQL Server
            $table->foreign('employee_id')
                  ->references('id')->on('employees');
                  // لا تضع onDelete هنا

            $table->foreign('employee_role_id')
                  ->references('id')->on('employee_roles');
                  // لا تضع onDelete هنا

            // هذا فقط SET NULL مسموح وآمن
            $table->foreign('assigned_by')
                  ->references('id')->on('accounts')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_role_pivot');
    }
};
