<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhyOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('why_offers', function (Blueprint $table) {
                $table->id(); // Auto-incrementing ID
                $table->string('name'); // Package name
                $table->decimal('price', 8, 2); // Price of the package
                $table->string('internet')->nullable(); // Internet amount, nullable
                $table->integer('messages')->nullable(); // Number of messages, nullable
                $table->integer('calls')->nullable(); // Number of call minutes, nullable
                $table->decimal('unit_price', 5, 2); // Unit price
                $table->integer('quantity'); // Quantity
                $table->integer('unified_code'); // Unified code
                $table->timestamps(); // Created at and updated at timestamps


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('why_offers');
    }
}


