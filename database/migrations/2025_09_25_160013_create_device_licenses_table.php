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

            // Ø±Ø¨Ø· Ø¨Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù… (Ø§Ù„Ø­Ø³Ø§Ø¨)
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnDelete();

            // ØªØ¹Ø±ÙŠÙ Ø§Ù„Ø¬Ù‡Ø§Ø²
            $table->string('device_uid', 128);
            $table->string('device_name')->nullable();
            $table->string('hardware_serial')->nullable();
            $table->string('machine_id')->nullable();

            // Ø§Ù„Ø­Ø§Ù„Ø© ÙÙ‚Ø· Ù…Ø±Ø®Øµ/ØºÙŠØ± Ù…Ø±Ø®Øµ (Ø¨Ø¯ÙˆÙ† default)
            $table->enum('status', ['active', 'inactive'])->nullable();

            // Ù…Ø¯Ø© Ø§Ù„ØªØ±Ø®ÙŠØµ (Ø¨Ø¯ÙˆÙ† Ø£ÙŠ default)
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();

            // Ù…Ø¹Ù„ÙˆÙ…Ø§Øª Ø¥Ø¶Ø§ÙÙŠØ© Ø§Ø®ØªÙŠØ§Ø±ÙŠØ©
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();

            // Ø·ÙˆØ§Ø¨Ø¹ ÙˆÙ‚Øª Ø¨Ø¯ÙˆÙ† Ù‚ÙŠÙ… Ø§ÙØªØ±Ø§Ø¶ÙŠØ©
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['account_id', 'device_uid']);

            // ÙÙ‡Ø§Ø±Ø³ Ù…ÙÙŠØ¯Ø©
            $table->index('status');
            $table->index(['starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_licenses');
    }
};


