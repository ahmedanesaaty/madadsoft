<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('types')) {
            Schema::create('types', function (Blueprint $table) {
                $table->bigIncrements('id');

                // Ø¹Ù„Ø§Ù‚Ø© Ø°Ø§ØªÙŠØ© Ø¨Ù„Ø§ Ø£ÙŠ ÙƒØ§Ø³ÙƒÙŠØ¯ (Ù…Ø·Ù„ÙˆØ¨ Ù„ÙÙ€ SQL Server)
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->foreign('parent_id')
                      ->references('id')->on('types')
                      
                      ;

                // Morph
                $table->string('model_type')->nullable();
                $table->unsignedBigInteger('model_id')->nullable();

                // Types
                $table->string('for')->default('posts')->nullable();
                $table->string('type')->default('category')->nullable();

                $table->string('name');
                $table->string('key')->unique();
                $table->text('description')->nullable();

                // Icon & Color
                $table->string('color')->nullable();
                $table->string('icon')->nullable();

                $table->boolean('is_activated')->default(true)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('types');
    }
};


