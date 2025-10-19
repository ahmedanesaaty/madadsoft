<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_licenses', function (Blueprint $table) {
            $table->id();

            // ربط بالمستخدم (الحساب)
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnDelete();

            // تعريف الجهاز
            $table->string('device_uid', 128);
            $table->string('device_name')->nullable();
            $table->string('hardware_serial')->nullable();
            $table->string('machine_id')->nullable();

            // الحالة فقط مرخص/غير مرخص (بدون default)
            $table->enum('status', ['active', 'inactive'])->nullable();

            // مدة الترخيص (بدون أي default)
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();

            // معلومات إضافية اختيارية
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();

            // طوابع وقت بدون قيم افتراضية
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            // منع تكرار نفس الجهاز لنفس المستخدم
            $table->unique(['account_id', 'device_uid']);

            // فهارس مفيدة
            $table->index('status');
            $table->index(['starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_licenses');
    }
};
