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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id');
            $table->unsignedBigInteger('stock_id');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('free_qty')->default(0)->nullable();
            $table->decimal('unit_price',6,2);
            $table->decimal('unit_discount',6,2)->default(0)->nullable();
            $table->decimal('unit_tax_amount',6,2)->default(0)->nullable();
            // $table->decimal('_amount',12,2)->default(0);

            $table->timestamps();
            $table->unique('invoice_id', 'stock_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};


