<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (!Schema::hasColumn('tbltargat', 'comparison_type_id')) {
                $table->foreignId('comparison_type_id')
                    ->nullable()
                    ->constrained('comparison_types')
                    ->nullOnDelete()
                    ->after('operation_type');
            }

            if (!Schema::hasColumn('tbltargat', 'amount')) {
                $table->decimal('amount', 18, 3)->nullable()->after('comparison_type_id'); // ÙŠØ³ØªØ®Ø¯Ù… Ù„Ù„Ù…ÙØ±Ø¯ + ÙƒÙ€(Ù…Ù†) ÙÙŠ "Ø¨ÙŠÙ†"
            }

            if (!Schema::hasColumn('tbltargat', 'amount_max')) {
                $table->decimal('amount_max', 18, 3)->nullable()->after('amount'); // ÙŠØ³ØªØ®Ø¯Ù… ÙƒÙ€(Ø¥Ù„Ù‰) ÙÙ‚Ø· Ø¹Ù†Ø¯ "Ø¨ÙŠÙ†"
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (Schema::hasColumn('tbltargat', 'comparison_type_id')) {
                $table->dropConstrainedForeignId('comparison_type_id');
            }
            if (Schema::hasColumn('tbltargat', 'amount_max')) {
                $table->dropColumn('amount_max');
            }
            // ØºØ§Ù„Ø¨Ù‹Ø§ Ù†ÙØ¨Ù‚ÙŠ amount Ù…ÙˆØ¬ÙˆØ¯Ù‹Ø§ØŒ Ø§Ø­Ø°ÙÙ‡ Ù„Ùˆ Ø£Ø±Ø¯Øª:
            // if (Schema::hasColumn('tbltargat', 'amount')) $table->dropColumn('amount');
        });
    }
};


