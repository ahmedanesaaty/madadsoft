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
        Schema::create('wallet_transaction', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->morphs('payable');
            // $table->foreignId('wallet_id')->constrained('customer_multi_wallet')->onDelete('cascade');
            // $table->foreignId('entitie_id')->constrained('ifrs_entities')->onDelete('restrict');
            $table->enum('type', ['deposit', 'withdraw']);
            $table->decimal('amount', 15, 2);
            $table->boolean('confirmed')->default(true);
            $table->unsignedBigInteger('wallet_id')->nullable();
            $table->foreign('wallet_id')->references('id')->on('customer_multi_wallet')
                ->onDelete('restrict')->onUpdate('cascade');
            $table->unsignedBigInteger('entitie_id')->nullable();
            $table->foreign('entitie_id')->references('id')->on('ifrs_entities')
                ->onDelete('restrict')->onUpdate('cascade');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transaction');
    }
};
