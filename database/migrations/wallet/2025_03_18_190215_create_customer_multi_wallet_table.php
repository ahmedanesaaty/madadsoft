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
        Schema::create('customer_multi_wallet', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // $table->foreignId('currency_id')->constrained()->onDelete('restrict');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->string('wallet_id')->unique();
            $table->foreign('currency_id')->references('id')
            ->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');
            $table->foreign('user_id')->references('id')
            ->on('customer_wallet')->onDelete('restrict');
            $table->unique(['user_id', 'currency_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_multi_wallet');
    }
};
