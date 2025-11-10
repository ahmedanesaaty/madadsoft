<?php
// database/migrations/2025_11_10_000000_create_tblcurrency_sms_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tblcurrency_sms', function (Blueprint $table) {
            $table->bigIncrements('id');

            // نفس نمط CurrencyCommission لكن مربوطة بحسابات SMS
            $table->unsignedBigInteger('entity_id');                 // الكيان (بدون قيود FK)
            $table->unsignedTinyInteger('transfer_type');            // 1 قبض / 2 توريد

            // العملة
            $table->boolean('all_currencies')->default(false);       // كافة العملات
            $table->unsignedBigInteger('currency_id')->default(0);   // 0 = كافة العملات، >0 = عملة محددة

            // المجال والقيمة
            $table->decimal('amount_min', 18, 3)->nullable();
            $table->decimal('amount_max', 18, 3)->nullable();
            $table->decimal('commission_amount', 18, 3)->nullable();

            // التفعيل
            $table->boolean('is_active')->default(true);

            // الحسابات
            $table->boolean('all_accounts')->default(false);         // كافة الحسابات
            $table->unsignedBigInteger('sms_account_id')->default(0);// 0 = كافة الحسابات، >0 = حساب محدد

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblcurrency_sms');
    }
};
