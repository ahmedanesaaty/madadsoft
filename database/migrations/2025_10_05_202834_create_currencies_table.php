<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();

            // Ù…Ø«Ù„ whats_transfers
            $table->foreignId('entity_id');

            // Ø­Ù‚Ù„ ÙˆØ§Ø­Ø¯ ÙÙ‚Ø·: Ø§Ø³Ù… Ø§Ù„Ø¹Ù…Ù„Ø© Ø¨Ø§Ù„Ø¹Ø±Ø¨ÙŠ
            $table->string('currencie_name', 100);

            $table->timestamps();

            // ÙÙ‡Ø§Ø±Ø³
            $table->unique(['entity_id', 'currencie_name']);
            $table->index('currencie_name');

            // Ø§Ù„Ø±Ø¨Ø· Ø¨ÙƒÙŠØ§Ù†Ø§Øª IFRS
            $table->foreign('entity_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix') . 'entities')
                  ;
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};


