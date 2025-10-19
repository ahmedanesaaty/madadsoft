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
        Schema::create('trip_booking', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->string('passenger_name');
            $table->string('passport_number');
            $table->string('phone_number');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->decimal('total_price', 10, 2);
            $table->string('currency', 3);
            $table->string('pass_photo')->nullable();
            $table->dateTime('birth_date')->nullable();
            $table->unsignedBigInteger('trip_id');
            $table->foreign('trip_id')->on('ntrips')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
            $table->string('transfer_photo')->nullable();
            $table->timestamp('transfer_date')->nullable();
            // add foreign key
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('customer_wallet')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
                ->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_booking');
    }
};
