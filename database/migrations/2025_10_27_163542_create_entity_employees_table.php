<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('entity_employees')) return;

        Schema::create('entity_employees', function (Blueprint $table) {
            $table->bigIncrements('id');

            // ربط بالكيان (نفس أسلوبك في expression_aliases)
            $table->foreignId('entity_id');

            // الحقلان المطلوبان فقط
            $table->string('employee_name', 150); // اسم الموظف
            $table->boolean('active')->default(true);

            $table->timestamps();

            // FK إلى جدول الكيانات - عدّل الاسم إذا مختلف عندك
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities');

            // تفريد اسم الموظف داخل نفس الكيان
            $table->unique(['entity_id', 'employee_name'], 'entity_emp_unique_employee_name');

            // فهرس مفيد للاستعلامات
            $table->index(['entity_id', 'active'], 'entity_emp_entity_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entity_employees');
    }
};
