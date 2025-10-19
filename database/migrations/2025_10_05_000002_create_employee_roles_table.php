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
        Schema::create('employee_roles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id')->comment('الكيان/الشركة المالكة');
            $table->string('name')->comment('اسم الدور (slug)');
            $table->string('display_name')->comment('الاسم المعروض');
            $table->text('description')->nullable()->comment('وصف الدور');
            $table->string('module', 50)->comment('النظام المرتبط (من SystemModule enum)');
            $table->json('permissions')->comment('الصلاحيات: view, create, edit, delete');
            $table->boolean('is_active')->default(true)->comment('هل الدور نشط؟');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities')
                ->onDelete('cascade');

            // Unique Constraints
            $table->unique(['entity_id', 'name'], 'unique_role_name');
            
            // Indexes
            $table->index('entity_id');
            $table->index('module');
            $table->index('is_active');
            $table->index(['entity_id', 'module']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_roles');
    }
};

