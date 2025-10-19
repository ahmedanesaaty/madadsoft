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
        Schema::create('in_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('express');

            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('purpose_id')->nullable();

            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('com_currency_id');


            $table->tinyInteger('transfer_type')->default(1); //1 receipt,2 import
            $table->decimal('amount',12,2)->default(0);
            $table->foreign('currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');

            $table->foreign('account_id')->references('id')->on(config('ifrs.table_prefix').'accounts')->onDelete('restrict');


            $table->decimal('com',6,2)->default(0);
            $table->foreign('com_currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');

            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix') . 'entities')->onDelete('restrict');

            $table->foreign('user_id')->references('id')->on('users')->nullable();

            $table->foreign('transaction_id')->nullable()->references('id')->on(config('ifrs.table_prefix') . 'transactions')->onDelete('restrict');

            $table->foreign('purpose_id')->references('id')->on('purposes')->onDelete('restrict');

            $table->string('sender_name');
            $table->string('sender_mobile');
            $table->string('receipt_name');
            $table->string('receipt_mobile');

            $table->string('note')->nullable();

            $table->date("transfer_date");
            $table->string('state');
            $table->tinyInteger('doc_status')->default(0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('in_transfers');
    }
};
