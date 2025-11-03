<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // Ø§Ø¬Ø¹Ù„ Ø§Ù„Ø­Ù‚Ù„ ÙŠÙ‚Ø¨Ù„ 0/1/2
            $table->unsignedTinyInteger('status')->default(1)->change();
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->boolean('status')->default(true)->change();
        });
    }
};


