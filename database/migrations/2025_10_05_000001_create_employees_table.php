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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id')->comment('Ø§Ù„ÙƒÙŠØ§Ù†/Ø§Ù„Ø´Ø±ÙƒØ© Ø§Ù„Ù…Ø§Ù„ÙƒØ©');
            $table->string('name')->comment('Ø§Ø³Ù… Ø§Ù„Ù…ÙˆØ¸Ù');
            $table->string('username')->comment('Ø§Ø³Ù… Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù…');
            $table->string('email')->nullable()->comment('Ø§Ù„Ø¨Ø±ÙŠØ¯ Ø§Ù„Ø¥Ù„ÙƒØªØ±ÙˆÙ†ÙŠ');
            $table->string('password')->comment('ÙƒÙ„Ù…Ø© Ø§Ù„Ù…Ø±ÙˆØ± Ø§Ù„Ù…Ø´ÙØ±Ø©');
            $table->boolean('is_active')->default(true)->comment('Ù‡Ù„ Ø§Ù„Ù…ÙˆØ¸Ù Ù†Ø´Ø·ØŸ');
            $table->text('notes')->nullable()->comment('Ù…Ù„Ø§Ø­Ø¸Ø§Øª');
            $table->timestamp('last_login_at')->nullable()->comment('Ø¢Ø®Ø± ØªØ³Ø¬ÙŠÙ„ Ø¯Ø®ÙˆÙ„');
            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities')
                ->onDelete('cascade');

            // Unique Constraints
            $table->unique(['entity_id', 'username'], 'unique_employee_username');
            
            // Indexes
            $table->index('entity_id');
            $table->index('is_active');
            $table->index(['entity_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};



