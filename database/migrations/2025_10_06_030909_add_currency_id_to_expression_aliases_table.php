<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expression_aliases', function (Blueprint $table) {
            // Ø£Ø¶Ù Ø§Ù„Ø¹Ù…ÙˆØ¯ ÙÙ‚Ø· Ø¥Ø°Ø§ ØºÙŠØ± Ù…ÙˆØ¬ÙˆØ¯
            if (! Schema::hasColumn('expression_aliases', 'currency_id')) {
                $table->foreignId('currency_id')
                    ->nullable()
                    ->after('alias')
                    ->constrained('currencies')
                    ->cascadeOnUpdate()
                    ->nullOnDelete(); // Ø¥Ø°Ø§ Ø§Ù†Ø­Ø°ÙØª Ø§Ù„Ø¹Ù…Ù„Ø© Ù†Ø®Ù„ÙŠÙ‡Ø§ NULL
            }
        });
    }

    public function down(): void
    {
        Schema::table('expression_aliases', function (Blueprint $table) {
            if (Schema::hasColumn('expression_aliases', 'currency_id')) {
                // Ø¥Ø³Ù‚Ø§Ø· Ø§Ù„Ù€ FK Ø«Ù… Ø§Ù„Ø¹Ù…ÙˆØ¯ (ØªØ¨Ø¹Ø§Ù‹ Ù„Ø¥ØµØ¯Ø§Ø±Ùƒ)
                // Ø§Ù„Ø·Ø±ÙŠÙ‚Ø© Ø§Ù„Ø­Ø¯ÙŠØ«Ø©:
                if (method_exists($table, 'dropConstrainedForeignId')) {
                    $table->dropConstrainedForeignId('currency_id');
                } else {
                    // fallback Ù„Ù„Ø£Ù‚Ø¯Ù…
                    $table->dropForeign('expression_aliases_currency_id_foreign');
                    $table->dropColumn('currency_id');
                }
            }
        });
    }
};


