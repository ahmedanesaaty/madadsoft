<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // يضيف فقط sender_mobile و alt_entity_name إذا غير موجودين
    public function up(): void
    {
        // نضيف sender_mobile (طوله 32) وقابل لـ NULL
        if (! Schema::hasColumn('whats_transfers', 'sender_mobile')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->string('sender_mobile', 32)->nullable();
            });
        }

        // نضيف alt_entity_name (طوله 191) وقابل لـ NULL
        if (! Schema::hasColumn('whats_transfers', 'alt_entity_name')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->string('alt_entity_name', 191)->nullable();
            });
        }
    }

    // يرجّع الحذف فقط لهذين العمودين لو احتجت rollback
    public function down(): void
    {
        if (Schema::hasColumn('whats_transfers', 'sender_mobile')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('sender_mobile');
            });
        }

        if (Schema::hasColumn('whats_transfers', 'alt_entity_name')) {
            Schema::table('whats_transfers', function (Blueprint $table) {
                $table->dropColumn('alt_entity_name');
            });
        }
    }
};
