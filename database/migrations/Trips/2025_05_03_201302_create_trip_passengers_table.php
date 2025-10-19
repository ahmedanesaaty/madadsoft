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
        Schema::create('trip_passengers', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('trip_booking_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('trip_booking_id');
            $table->foreign('trip_booking_id')->on('trip_booking')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
            $table->string('name');
            $table->string('passport_number');
            $table->string('phone_number')->nullable();
            $table->boolean('is_primary')->default(false);
            // $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            // ->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_passengers');
    }
};
