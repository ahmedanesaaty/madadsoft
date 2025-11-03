<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (!Schema::hasColumn('whats_transfers', 'transfer_type')) {
                $table->tinyInteger('transfer_type')
                    ->default(1) // 1=Ù‚Ø¨Ø¶, 2=ØªÙˆØ±ÙŠØ¯
                    ->comment('1=receipt(Ù‚Ø¨Ø¶), 2=deposit(ØªÙˆØ±ÙŠØ¯)')
                    ->after('currency');
                $table->index('transfer_type', 'whats_transfers_transfer_type_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (Schema::hasColumn('whats_transfers', 'transfer_type')) {
                $table->dropIndex('whats_transfers_transfer_type_idx');
                $table->dropColumn('transfer_type');
            }
        });
    }
};


