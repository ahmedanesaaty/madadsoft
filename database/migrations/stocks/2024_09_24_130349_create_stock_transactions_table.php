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
        Schema::create('stock_docs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('location_id');


            $table->string('description')->nullable();
            $table->string('ref_id')->nullable();
            $table->unsignedBigInteger('party_id')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->unsignedBigInteger('user_id')->nullable();

            $table->tinyInteger('operation_type')->default(1); //1 in qty,2 out qty
            $table->date("transaction_date");
            $table->string('transaction_type')->nullable(); //


            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts')
           ->onUpdate('restrict')
            ->onDelete('cascade')
            ;

            // $table->foreign('location_id')->references('id')->on('locations')
            // ->onUpdate('restrict')
            // ->onDelete('cascade');
            $table->foreign('party_id')->references('id')->on('parties')
            ->onUpdate('restrict')
            ->onDelete('cascade');
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');


           $table->tinyInteger('doc_status')->default(0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_docs');
    }
};
