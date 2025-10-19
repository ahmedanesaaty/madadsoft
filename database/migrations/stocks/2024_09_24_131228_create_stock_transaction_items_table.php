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
        Schema::create('stock_doc_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stock_doc_id');
            $table->unsignedBigInteger('stock_id');
           // $table->unsignedBigInteger('item_id')->nullable();

            $table->decimal('quantity', 8, 2)->default(0);
            $table->decimal('cost', 6, 2)->default(0)->nullable();
            // $table->unsignedBigInteger('metric_id')->nullable();
            // $table->unsignedBigInteger('metric_rate')->nullable();
            $table->timestamps();

            $table->tinyInteger('status')->default(0)->nullable(); //0 not commit, committed
            $table->foreign('stock_id')->references('id')->on('stocks')

            ->onUpdate('restrict')
           // ->onDelete('set null')
            ;
            // $table->foreign('item_id')->references('id')->on('items')
            // ->onUpdate('restrict')
            // // ->onDelete('set null')
            //  ;
            $table->foreign('stock_doc_id')->references('id')->on('stock_docs')
            ->onUpdate('restrict')
           // ->onDelete('set null')
            ;


            $table->unique('stock_doc_id', 'stock_id');
            // $table->foreign('metric_id')->references('id')->on('metrics')
            //     ->onUpdate('restrict')
            //     ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_doc_items');
    }
};
