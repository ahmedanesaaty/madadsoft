<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbltargat', function (Blueprint $table) {
            $table->id();

            // الكيان (Entity)
            $table->foreignId('entity_id');

            // نوع العملية
            $table->string('operation_type', 50);

            // اسم الحساب (يسمح NULL إذا "كافة الحسابات")
            $table->string('targatname')->nullable();

            // "كافة الحسابات"؟
            $table->boolean('all_accounts')->default(false);

            // العملة (نص/كود)
            $table->string('currency', 20)->nullable();

            // الجهة الأصلية / البديلة
            $table->string('original_party')->nullable();
            $table->string('alternate_party')->nullable();

            $table->timestamps();

            // ربط الكيان (عدّل جدول entities حسب مشروعك)
            $table->foreign('entity_id')
                ->references('id')
                ->on(config('ifrs.table_prefix', '') . 'entities')
                ->onDelete('restrict');

            // فهارس فقط (بدون UNIQUE لعدم التعطيل)
            $table->index(['entity_id', 'operation_type']);
            $table->index('all_accounts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbltargat');
    }
};
