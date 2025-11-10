<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbltargatsms', function (Blueprint $table) {
            $table->bigIncrements('id');

            // أعمدة بدون أي قيود خارجية أو فهارس خاصة
            $table->unsignedBigInteger('entity_id');                 // الكيان
            $table->unsignedBigInteger('sms_account_id')->nullable(); // حساب SMS (يُترك فارغاً عند "كافة الحسابات")
            $table->boolean('all_accounts')->default(false);         // كافة الحسابات

            // نوع العملية: 1 قبض / 2 توريد (كمبو إلزامي)
            $table->unsignedTinyInteger('transfer_type');

            // نوع المقارنة + المبالغ
            $table->unsignedBigInteger('comparison_type_id');        // نوع المقارنة
            $table->decimal('amount', 18, 3)->nullable();            // قيمة مفردة أو "من" عند between
            $table->decimal('amount_max', 18, 3)->nullable();        // "إلى" عند between فقط

            // العملة: 0 = كافة العملات، >0 = معرّف عملة
            $table->unsignedBigInteger('currency_id')->default(0);

            // الجهة والجهة البديلة
            $table->string('original_party', 255)->nullable();
            $table->string('alternate_party', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbltargatsms');
    }
};
