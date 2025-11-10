<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tblcurrency_rates', function (Blueprint $table) {
            $table->id();

            // التينانت
            $table->unsignedBigInteger('entity_id')->index();

            // ربط العملة (بدون FK إلزامي لتجنّب مشاكل البيانات القديمة)
            $table->unsignedBigInteger('currency_id')->index();

            // سعر الصرف (بدون قيمة افتراضية)
            $table->decimal('rate', 18, 6);

            $table->timestamps();

            // فهرس شائع للجلب حسب التينانت والعملة
            $table->index(['entity_id', 'currency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblcurrency_rates');
    }
};
