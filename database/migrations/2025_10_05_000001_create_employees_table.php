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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id')->comment('الكيان/الشركة المالكة');
            $table->string('name')->comment('اسم الموظف');
            $table->string('username')->comment('اسم المستخدم');
            $table->string('email')->nullable()->comment('البريد الإلكتروني');
            $table->string('password')->comment('كلمة المرور المشفرة');
            $table->boolean('is_active')->default(true)->comment('هل الموظف نشط؟');
            $table->text('notes')->nullable()->comment('ملاحظات');
            $table->timestamp('last_login_at')->nullable()->comment('آخر تسجيل دخول');
            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities')
                ->onDelete('cascade');

            // Unique Constraints
            $table->unique(['entity_id', 'username'], 'unique_employee_username');
            
            // Indexes
            $table->index('entity_id');
            $table->index('is_active');
            $table->index(['entity_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};

