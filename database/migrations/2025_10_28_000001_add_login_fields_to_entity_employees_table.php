<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('entity_employees', function (Blueprint $table) {
            // SQL Server / MySQL كلاهما مدعوم. الطول 255 كافٍ للهاش
            $table->string('password', 255)->nullable()->after('employee_name');
        });
    }

    public function down(): void
    {
        Schema::table('entity_employees', function (Blueprint $table) {
            $table->dropColumn('password');
        });
    }
};
