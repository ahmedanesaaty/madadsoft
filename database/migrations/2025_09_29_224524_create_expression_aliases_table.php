<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('expression_aliases')) return;

        Schema::create('expression_aliases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('entity_id');

            $table->string('kind', 32);
            $table->string('original', 255);
            $table->string('alias', 255);

            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('priority')->nullable();

            $table->timestamps();

            // Ù„Ø§Ø­Ø¸ Ø§Ø³Ù… Ø¬Ø¯ÙˆÙ„ Ø§Ù„ÙƒÙŠØ§Ù† â€” Ø¹Ø¯Ù‘Ù„Ù‡ Ù„Ùˆ Ø¹Ù†Ø¯Ùƒ Prefix Ù…Ø®ØªÙ„Ù
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities')
                ;

            $table->unique(['entity_id','kind','original'], 'expr_alias_unique');
            $table->index(['entity_id','kind'], 'expr_alias_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expression_aliases');
    }
};


