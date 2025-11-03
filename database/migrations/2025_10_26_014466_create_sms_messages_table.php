<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // لو الجدول موجود مسبقاً لا يُعاد إنشاؤه
        if (Schema::hasTable('sms_messages')) return;

        Schema::create('sms_messages', function (Blueprint $table) {
            $table->bigIncrements('id');

            // 👈 مهم للتعدد (tenancy) تماماً مثل expression_aliases
            $table->foreignId('entity_id');

            // الحقول المطلوبة فقط:
            $table->string('sender_number', 32);   // رقم الحساب / الهاتف
            $table->longText('original_message');  // الرسالة الأصلية (خام)
            $table->boolean('active')->default(true); // الحالة: 1 مفعل / 0 غير مفعل

            $table->timestamps();

            // مرجع الكيان (نفس أسلوبك في expression_aliases)
            // عدّل الاسم لو جدول الكيانات عندك باسم مختلف
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities');

            // فهارس مفيدة
            $table->index(['entity_id', 'created_at'], 'sms_entity_date_idx');
            $table->index('sender_number', 'sms_sender_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_messages');
    }
};
