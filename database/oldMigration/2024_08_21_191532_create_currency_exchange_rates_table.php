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
        Schema::create('currency_exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id');
            $table->decimal('selling',6,2)->default(1);
            $table->decimal('buying',6,2)->default(1);
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('to_currency_id');

            $table->foreign('currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');
            $table->foreign('to_currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');

            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix') . 'entities')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations. ->onDelete('restrict')
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_exchange_rates');
    }
};
