<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Schema::create('trips', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('company_id')->constrained();
        //     $table->string('title');
        //     $table->text('description');
        //     $table->string('departure_location');
        //     $table->string('destination_location');
        //     $table->enum('transportation_type', ['plane', 'bus', 'car']);
        //     $table->decimal('price', 10, 2);
        //     $table->integer('available_seats');
        //     $table->dateTime('departure_time');
        //     $table->dateTime('arrival_time');
        //     $table->timestamps();
        // });
    }

    public function down()
    {
        Schema::dropIfExists('trips');
    }
};
