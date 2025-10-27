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
            $table->text('reason')->nullable(); // Ø³Ø¨Ø¨ Ø§Ù„Ø·Ù„Ø¨
            $table->text('admin_notes')->nullable(); // Ù…Ù„Ø§Ø­Ø¸Ø§Øª Ø§Ù„Ø£Ø¯Ù…Ù†
            $table->timestamp('starts_at')->nullable(); // ØªØ§Ø±ÙŠØ® Ø¨Ø¯Ø¡ Ø§Ù„ØªØ±Ø®ÙŠØµ
            $table->timestamp('expires_at')->nullable(); // ØªØ§Ø±ÙŠØ® Ø§Ù†ØªÙ‡Ø§Ø¡ Ø§Ù„ØªØ±Ø®ÙŠØµ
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


