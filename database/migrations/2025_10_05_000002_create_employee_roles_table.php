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
        Schema::create('employee_roles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id')->comment('Ø§Ù„ÙƒÙŠØ§Ù†/Ø§Ù„Ø´Ø±ÙƒØ© Ø§Ù„Ù…Ø§Ù„ÙƒØ©');
            $table->string('name')->comment('Ø§Ø³Ù… Ø§Ù„Ø¯ÙˆØ± (slug)');
            $table->string('display_name')->comment('Ø§Ù„Ø§Ø³Ù… Ø§Ù„Ù…Ø¹Ø±ÙˆØ¶');
            $table->text('description')->nullable()->comment('ÙˆØµÙ Ø§Ù„Ø¯ÙˆØ±');
            $table->string('module', 50)->comment('Ø§Ù„Ù†Ø¸Ø§Ù… Ø§Ù„Ù…Ø±ØªØ¨Ø· (Ù…Ù† SystemModule enum)');
            $table->json('permissions')->comment('Ø§Ù„ØµÙ„Ø§Ø­ÙŠØ§Øª: view, create, edit, delete');
            $table->boolean('is_active')->default(true)->comment('Ù‡Ù„ Ø§Ù„Ø¯ÙˆØ± Ù†Ø´Ø·ØŸ');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities')
                ->onDelete('cascade');

            // Unique Constraints
            $table->unique(['entity_id', 'name'], 'unique_role_name');
            
            // Indexes
            $table->index('entity_id');
            $table->index('module');
            $table->index('is_active');
            $table->index(['entity_id', 'module']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_roles');
    }
};



