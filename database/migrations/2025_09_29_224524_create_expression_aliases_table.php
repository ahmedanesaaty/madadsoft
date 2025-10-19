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

            // لاحظ اسم جدول الكيان — عدّله لو عندك Prefix مختلف
            $table->foreign('entity_id')
                ->references('id')
                ->on('ifrs_entities')
                ->onDelete('restrict');

            $table->unique(['entity_id','kind','original'], 'expr_alias_unique');
            $table->index(['entity_id','kind'], 'expr_alias_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expression_aliases');
    }
};
