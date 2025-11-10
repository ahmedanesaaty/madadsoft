<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->string('chat_id', 191)->nullable();
            $table->string('quoted_id', 191)->nullable();

            $table->index('chat_id', 'whats_transfers_chat_id_index');
            $table->index('quoted_id', 'whats_transfers_quoted_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->dropIndex('whats_transfers_chat_id_index');
            $table->dropIndex('whats_transfers_quoted_id_index');

            $table->dropColumn(['chat_id', 'quoted_id']);
        });
    }
};
