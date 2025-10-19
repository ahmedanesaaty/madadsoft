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
        Schema::table('stock_doc_items', function (Blueprint $table) {
            $table->dropForeign(['stock_doc_id']);
            $table->foreign('stock_doc_id')->references('id')->on('stock_docs')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_doc_items', function (Blueprint $table) {
            $table->foreign('stock_doc_id')->references('id')->on('stock_docs')->onUpdate('restrict')->onDelete('restrict');
            $table->dropForeign(['stock_doc_id']);
        });
    }
};
