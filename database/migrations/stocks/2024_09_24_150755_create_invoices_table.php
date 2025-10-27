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

            $table->tinyInteger('invoice_type')->default(1); // 1 sales, 2 purchase
            $table->tinyInteger('payment_type')->default(1); // 1 cash, 2 credit

            $table->unsignedBigInteger('location_id');
            $table->unsignedBigInteger('party_id');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->unsignedBigInteger('stock_doc_id')->nullable();

            $table->string('note')->nullable();

            $table->decimal('invoice_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0)->nullable();
            $table->date('invoice_date');

            // مبدئيًا نخلي location_id بدون FK لتفادي تعارضات ترتيب الهجرات (أرجع نضيفه لاحقًا إذا احتجت)
            // $table->foreign('location_id')->references('id')->on('locations');

            // لا كاسكيد على parties (NO ACTION افتراضيًا) لتجنّب مسارات كاسكيد إضافية
            $table->foreign('party_id')
                  ->references('id')
                  ->on('parties');

            // هنا نستبدل الكاسكيد بـ nullOnDelete() لأن العمود nullable
            $table->foreign('stock_doc_id')
                  ->references('id')
                  ->on('stock_docs')
                  ->nullOnDelete();

            // انتبه: لا تضع ->nullable() على الـ foreign نفسه — الـ nullable يكون على العمود (وهو كذلك)
            $table->foreign('transaction_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix').'transactions');

            $table->foreign('currency_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix').'currencies');

            $table->foreign('entity_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix').'entities');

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
