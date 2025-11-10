<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tblwhats_transfer_errors', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('entity_id')->index();

            // ربط اختياري مع عملية واتساب (لو توفّر لديك whats_transfers)
            $table->unsignedBigInteger('transfer_id')->nullable()->index();

            // الرسالة الأصلية طويلة جدًا (حتى ملايين الحروف): LONGTEXT
            $table->longText('original_message');

            $table->text('reject_reason')->nullable();

            // مصدر اختياري (واتساب/أندرويد/ويندوز...) لو احتجته لاحقًا
            $table->unsignedTinyInteger('message_source')->nullable()
                  ->comment('1=WhatsApp, 2=Android, 3=Windows');

            $table->timestamps();

            // فهارس شائعة
            $table->index(['entity_id', 'created_at']);
            $table->index(['entity_id', 'transfer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblwhats_transfer_errors');
    }
};
