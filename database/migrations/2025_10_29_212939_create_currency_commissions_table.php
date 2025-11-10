<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('currency_commissions', function (Blueprint $table) {
            $table->id();

            // الكيان (Tenant)
            $table->unsignedBigInteger('entity_id')->index();

            // نوع العملية/المستند: 1=قبض، 2=توريد
            $table->unsignedTinyInteger('transfer_type');

            // كافة العملات؟ إذا true نخزّن currency_id = 0
            $table->boolean('all_currencies')->default(false);

            // العملة: 0 = كافة العملات
            $table->unsignedBigInteger('currency_id')->default(0)->index();

            // مجال المبلغ
            $table->decimal('amount_min', 18, 3);
            $table->decimal('amount_max', 18, 3);

            // قيمة المقابل/العمولة
            $table->decimal('commission_amount', 18, 3);

            // مفعل/غير مفعل (افتراضي مفعل)
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // فهرس عملي للاستعلامات الشائعة
            $table->index(['entity_id', 'transfer_type', 'currency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_commissions');
    }
};
