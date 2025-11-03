<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // ØªÙƒØ¨ÙŠØ± Ø­Ù‚Ù„ Ø§Ù„Ø¹Ù…Ù„Ø© Ù…Ù† 10 Ø¥Ù„Ù‰ 50 Ø­Ø±Ù
            $table->string('currency', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->string('currency', 10)->nullable()->change();
        });
    }
};


