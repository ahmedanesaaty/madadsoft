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
        Schema::create('sell_buy_currencies', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('currency_id');
            $table->tinyInteger('operation_type')->default(1); //1 sell,2 buy
            $table->decimal('amount',12,2)->default(0);
            $table->decimal('cost_amount',12,2)->default(0);
            $table->decimal('exchange_rate',5,2)->default(1);
            $table->unsignedBigInteger('cost_currency_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('sell_purpose_id')->nullable();
            $table->unsignedBigInteger('identity_type_id')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->foreign('currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');
            $table->foreign('account_id')->references('id')->on(config('ifrs.table_prefix').'accounts')->onDelete('restrict');
            // $table->decimal('com',6,2)->default(0);
            $table->foreign('cost_currency_id')->references('id')->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix') . 'entities')->onDelete('restrict');
            $table->foreign('user_id')->references('id')->on('users')->nullable();
            $table->foreign('transaction_id')->nullable()->references('id')->on(config('ifrs.table_prefix') . 'transactions')->onDelete('restrict');
            $table->foreign('sell_purpose_id')->references('id')->on('sell_purposes')->onDelete('restrict');
            $table->foreign('identity_type_id')->references('id')->on('identity_types')->onDelete('restrict');
            $table->string('customer_name')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('identity_id')->nullable();
            $table->string('money_resource')->nullable();
            $table->string('note')->nullable();
            $table->date("operation_date");
            // $table->string('state');
            $table->tinyInteger('doc_status')->default(0)->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sell_buy_currencies');
    }
};
