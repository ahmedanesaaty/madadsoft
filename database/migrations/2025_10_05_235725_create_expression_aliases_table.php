<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Ù„Ùˆ Ø§Ù„Ø¬Ø¯ÙˆÙ„ Ù…ÙˆØ¬ÙˆØ¯ Ø¨Ø§Ù„ÙØ¹Ù„ØŒ ØªØ®Ø·Ù‘ÙŽ Ø§Ù„Ø¥Ù†Ø´Ø§Ø¡
        if (Schema::hasTable('expression_aliases')) {
            return;
        }

        Schema::create('expression_aliases', function (Blueprint $table) {
            $table->id();

            // ÙƒÙŠØ§Ù† Ø§Ù„Ù†Ø¸Ø§Ù… (IFRS entities)
            $table->foreignId('entity_id');

            // Ø§Ù„Ù†ÙˆØ¹ (ÙŠÙØ¶Ø¨Ø· Ù…Ù† Ø§Ù„ÙˆØ§Ø¬Ù‡Ø©)
            $table->string('kind', 32);

            // Ø§Ù„Ø§Ø³Ù… Ø§Ù„Ø£ØµÙ„ÙŠ + Ø§Ù„Ø§Ø³Ù… Ø§Ù„Ø¨Ø¯ÙŠÙ„
            $table->string('original', 255);
            $table->string('alias', 255)->nullable();

            // Ø§Ù„Ø±Ø¨Ø· Ø¨Ø¬Ø¯ÙˆÙ„ Ø§Ù„Ø¹Ù…Ù„Ø§Øª
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->nullOnDelete();

            // Ø§Ø®ØªÙŠØ§Ø±ÙŠØ© ÙÙ‚Ø·
            $table->boolean('active')->nullable();
            $table->integer('priority')->nullable();

            $table->timestamps();

            // ÙÙ‡Ø§Ø±Ø³
            $table->index(['entity_id', 'kind']);
            $table->unique(['entity_id', 'kind', 'original', 'currency_id']);

            // FK Ù„Ù„ÙƒÙŠØ§Ù†
            $table->foreign('entity_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix') . 'entities')
                  ;
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expression_aliases');
    }
};


