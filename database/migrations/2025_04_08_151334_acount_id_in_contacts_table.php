<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->unsignedBigInteger('account_id')->nullable();
            $table->foreign('account_id')
                  ->references('id')
                  ->on('ifrs_accounts'); // Ø¨Ù„Ø§ restrict/cascade â€” Ø§Ù„Ø§ÙØªØ±Ø§Ø¶ÙŠ NO ACTION
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Ù…Ù‡Ù…: Ø§Ø³ØªØ®Ø¯Ù… Ø§Ù„ØµÙŠØºØ© Ø¨Ø§Ù„Ù…ØµÙÙˆÙØ© Ù„Ø§Ø³Ù… Ø§Ù„Ø¹Ù…ÙˆØ¯
            $table->dropForeign(['account_id']);
            $table->dropColumn('account_id');
        });
    }
};


