<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // Ø§Ù„Ù…Ø¨Ù„Øº ÙŠØµØ¨Ø­ Ù†Øµ Ø·ÙˆÙŠÙ„ (ÙŠÙ‚Ø¨Ù„ ÙƒÙ„Ù…Ø§Øª/Ø£Ø±Ù‚Ø§Ù…)
            $table->text('amount')->change();

            // Ø­Ù‚Ù„ Ù…Ø±Ø¬Ø¹ Ø§Ù„Ø­ÙˆØ§Ù„Ø© (Ù†Øµ/Ø±Ù‚Ù… Ø§Ø®ØªÙŠØ§Ø±ÙŠ)
            $table->string('reference_number', 191)->nullable()->after('message_type');
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->decimal('amount', 18, 3)->change();

            // Ø­Ø°Ù Ø­Ù‚Ù„ Ø§Ù„Ù…Ø±Ø¬Ø¹
            $table->dropColumn('reference_number');
        });
    }
};



