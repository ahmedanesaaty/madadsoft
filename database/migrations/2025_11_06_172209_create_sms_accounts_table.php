<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sms_accounts', function (Blueprint $table) {
            $table->id();

            // التينانت
            $table->unsignedBigInteger('entity_id')->index();

            // العمودان المطلوبان فقط
            $table->string('phone_number', 20)->index();     // رقم الهاتف
            $table->string('account_name', 191);             // اسم الحساب

            // فهرس فريد اختياري داخل التينانت
            $table->unique(['entity_id', 'phone_number']);

            $table->timestamps();

            // بدون FK لتجنّب مشاكل بيانات قديمة (يمكنك إضافته لاحقًا لو أردت)
            // $table->foreign('entity_id')->references('id')->on('entities')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_accounts');
    }
};
