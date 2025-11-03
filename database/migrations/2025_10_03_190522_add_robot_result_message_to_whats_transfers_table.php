<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (! Schema::hasColumn('whats_transfers', 'robot_result_message')) {
                // Ù†Øµ Ù…ÙØªÙˆØ­ Ù„Ø³Ø¨Ø¨ Ø§Ù„Ø±ÙØ¶ØŒ Ø¨Ø¹Ø¯ Ø§Ù„Ø±Ø³Ø§Ù„Ø© Ø§Ù„Ø£ØµÙ„ÙŠØ© (org_msg) Ù…Ø¨Ø§Ø´Ø±Ø©
                $table->text('robot_result_message')->nullable()->after('org_msg');
            }
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            if (Schema::hasColumn('whats_transfers', 'robot_result_message')) {
                $table->dropColumn('robot_result_message');
            }
        });
    }
};


