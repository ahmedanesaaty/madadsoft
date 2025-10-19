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
        Schema::create('trips_price', function (Blueprint $table) {
            $table->id();
            $table->enum('transportation_type', ['plane', 'bus', 'car']);
            $table->decimal('price', 10, 2);
            $table->string('currency')->default('USD');
            $table->decimal('duration_hours', 5, 2);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('departure_city_id');
            $table->foreign('departure_city_id')->on('citiys')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
            $table->unsignedBigInteger('destination_city_id');
            $table->foreign('destination_city_id')->on('citiys')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips_price');
    }
};
