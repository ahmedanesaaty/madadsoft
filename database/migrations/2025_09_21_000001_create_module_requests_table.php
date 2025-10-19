<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('module_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('ifrs_entities')->onDelete('cascade');
            $table->string('module'); // accounting, whatsapp_transfers, etc.
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
            $table->text('reason')->nullable(); // سبب الطلب
            $table->text('admin_notes')->nullable(); // ملاحظات الأدمن
            $table->timestamp('starts_at')->nullable(); // تاريخ بدء الترخيص
            $table->timestamp('expires_at')->nullable(); // تاريخ انتهاء الترخيص
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['entity_id', 'module'], 'entity_module_unique');
            $table->index(['entity_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('module_requests');
    }
};
