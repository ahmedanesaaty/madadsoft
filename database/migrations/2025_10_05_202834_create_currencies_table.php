<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();

            // مثل whats_transfers
            $table->foreignId('entity_id');

            // حقل واحد فقط: اسم العملة بالعربي
            $table->string('currencie_name', 100);

            $table->timestamps();

            // فهارس
            $table->unique(['entity_id', 'currencie_name']);
            $table->index('currencie_name');

            // الربط بكيانات IFRS
            $table->foreign('entity_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix') . 'entities')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
