<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_id')
                ->nullable()
                ->after('subject_id')
                ->comment('Ù…Ø¹Ø±Ù Ø§Ù„Ù…ÙˆØ¸Ù (Ø¥Ø°Ø§ ÙƒØ§Ù†Øª Ø§Ù„Ø¹Ù…Ù„ÙŠØ© Ù…Ù† Ù…ÙˆØ¸Ù)');

            $table->unsignedBigInteger('entity_id')
                ->nullable()
                ->after('employee_id')
                ->comment('Ù…Ø¹Ø±Ù Ø§Ù„ÙƒÙŠØ§Ù†/Ø§Ù„Ø´Ø±ÙƒØ©');

            // Indexes for better performance
            $table->index('employee_id');
            $table->index('entity_id');
            $table->index(['entity_id', 'employee_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropIndex(['employee_id']);
            $table->dropIndex(['entity_id']);
            $table->dropIndex(['entity_id', 'employee_id']);
            $table->dropColumn(['employee_id', 'entity_id']);
        });
    }
};



