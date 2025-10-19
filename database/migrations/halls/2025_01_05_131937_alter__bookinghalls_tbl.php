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
        Schema::table('hall_bookings', function (Blueprint $table) {
            // $table->foreignId('hall_id')->constrained('halls_tbl')->onDelete('restrict');
            // $table->unsignedInteger('insurance_type');
            $table->integer('insurance_amount')->nullable()->change();
            // $table->dateTime('booking_date')->change();
            // $table->foreign('insurance_type')->references('id')->on('Insurance')
			// 			->onDelete('restrict')
			// 			->onUpdate('cascade');
                        // ->constrained('EventType')

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hall_bookings');
    }
};
