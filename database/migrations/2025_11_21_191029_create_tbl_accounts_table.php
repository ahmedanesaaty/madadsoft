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
        Schema::create('tbl_accounts', function (Blueprint $table) {
            // نفس ستايل الجداول الأخرى
            $table->bigIncrements('id');

            // الكيان (بدون قيود FK - نفس نمط tblcurrency_sms)
            $table->unsignedBigInteger('entity_id');

            // اسم الحساب
            $table->string('account_name', 191);

            // ملاحظة
            $table->text('note')->nullable();

            // مفعل / غير مفعل
            $table->boolean('active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_accounts');
    }
};
