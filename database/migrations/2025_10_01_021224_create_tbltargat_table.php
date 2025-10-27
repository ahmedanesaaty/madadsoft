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

            // Ø§Ù„ÙƒÙŠØ§Ù† (Entity)
            $table->foreignId('entity_id');

            // Ù†ÙˆØ¹ Ø§Ù„Ø¹Ù…Ù„ÙŠØ©
            $table->string('operation_type', 50);

   
            $table->string('targatname')->nullable();

      
            $table->boolean('all_accounts')->default(false);

            // Ø§Ù„Ø¹Ù…Ù„Ø© (Ù†Øµ/ÙƒÙˆØ¯)
            $table->string('currency', 20)->nullable();

            // Ø§Ù„Ø¬Ù‡Ø© Ø§Ù„Ø£ØµÙ„ÙŠØ© / Ø§Ù„Ø¨Ø¯ÙŠÙ„Ø©
            $table->string('original_party')->nullable();
            $table->string('alternate_party')->nullable();

            $table->timestamps();

            // Ø±Ø¨Ø· Ø§Ù„ÙƒÙŠØ§Ù† (Ø¹Ø¯Ù‘Ù„ Ø¬Ø¯ÙˆÙ„ entities Ø­Ø³Ø¨ Ù…Ø´Ø±ÙˆØ¹Ùƒ)
            $table->foreign('entity_id')
                ->references('id')
                ->on(config('ifrs.table_prefix', '') . 'entities')
                ;

            // ÙÙ‡Ø§Ø±Ø³ ÙÙ‚Ø· (Ø¨Ø¯ÙˆÙ† UNIQUE Ù„Ø¹Ø¯Ù… Ø§Ù„ØªØ¹Ø·ÙŠÙ„)
            $table->index(['entity_id', 'operation_type']);
            $table->index('all_accounts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbltargat');
    }
};


