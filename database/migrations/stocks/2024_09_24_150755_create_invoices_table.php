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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->tinyInteger('invoice_type')->default(1); //1 in sales,2 out purchase
            $table->tinyInteger('payment_type')->default(1); //1 in cash ,2 out credit
            $table->unsignedBigInteger('location_id');
            $table->unsignedBigInteger('party_id');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->unsignedBigInteger('stock_doc_id')->nullable();


            $table->string('note')->nullable();


            $table->decimal('invoice_amount',12,2)->default(0);
            $table->decimal('tax_amount',12,2)->default(0)->nullable();
            $table->date("invoice_date");

            // $table->foreign('location_id')->references('id')->on('locations')
            // ->onUpdate('restrict')
            // ->onDelete('cascade');
            $table->foreign('party_id')->references('id')->on('parties')
            ->onUpdate('restrict')
            ->onDelete('cascade');
            $table->foreign('stock_doc_id')->references('id')->on('stock_docs')
            ->onUpdate('restrict')
            ->onDelete('cascade');

            $table->foreign('transaction_id')->nullable()->references('id')->on(config('ifrs.table_prefix') . 'transactions')->onDelete('restrict');
            $table->foreign('currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');

            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
