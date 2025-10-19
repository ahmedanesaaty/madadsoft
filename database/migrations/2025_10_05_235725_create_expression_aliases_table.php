<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // لو الجدول موجود بالفعل، تخطَّ الإنشاء
        if (Schema::hasTable('expression_aliases')) {
            return;
        }

        Schema::create('expression_aliases', function (Blueprint $table) {
            $table->id();

            // كيان النظام (IFRS entities)
            $table->foreignId('entity_id');

            // النوع (يُضبط من الواجهة)
            $table->string('kind', 32);

            // الاسم الأصلي + الاسم البديل
            $table->string('original', 255);
            $table->string('alias', 255)->nullable();

            // الربط بجدول العملات
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->nullOnDelete();

            // اختيارية فقط
            $table->boolean('active')->nullable();
            $table->integer('priority')->nullable();

            $table->timestamps();

            // فهارس
            $table->index(['entity_id', 'kind']);
            $table->unique(['entity_id', 'kind', 'original', 'currency_id']);

            // FK للكيان
            $table->foreign('entity_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix') . 'entities')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expression_aliases');
    }
};
