<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('whats_transfers', 'commission_deducted')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->boolean('commission_deducted')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('whats_transfers', 'commission_deducted')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('commission_deducted');
            });
        }
    }
};
