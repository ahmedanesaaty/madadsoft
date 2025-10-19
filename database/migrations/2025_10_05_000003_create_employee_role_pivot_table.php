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
            $table->id();
            $table->unsignedBigInteger('employee_id')->comment('معرف الموظف');
            $table->unsignedBigInteger('employee_role_id')->comment('معرف الدور');
            $table->unsignedBigInteger('assigned_by')->nullable()->comment('من قام بتعيين الدور (Account ID)');
            $table->timestamp('assigned_at')->useCurrent()->comment('تاريخ التعيين');

            // Foreign Keys
            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->onDelete('cascade');

            $table->foreign('employee_role_id')
                ->references('id')
                ->on('employee_roles')
                ->onDelete('cascade');

            $table->foreign('assigned_by')
                ->references('id')
                ->on('accounts')
                ->onDelete('set null');

            // Unique Constraints
            $table->unique(['employee_id', 'employee_role_id'], 'unique_employee_role');
            
            // Indexes
            $table->index('employee_id');
            $table->index('employee_role_id');
            $table->index('assigned_by');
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

