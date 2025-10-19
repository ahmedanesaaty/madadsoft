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
        Schema::create('ntrips', function (Blueprint $table) {
            $table->id();
            $table->dateTime('departure_time')->nullable();
            $table->dateTime('arrival_time')->nullable();
            $table->integer('waiting_time')->default(60); // in minutes
            $table->time('check_in_time')->nullable();
            $table->enum('transportation_type', ['bus', 'car'])->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 3)->nullable();
            $table->integer('available_seats')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('entitie_id');
            $table->foreign('entitie_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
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
        Schema::dropIfExists('ntrips');
    }
};
