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
        Schema::table('cln_Booking_tbl', function(Blueprint $table) {
			$table->time('shift2_frometime')->nullable();
			$table->time('shift2_totime')->nullable();
            $table->string('weekend_days')->nullable();
            $table->boolean('has_shift_2');

		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('cln_Booking_tbl');
    }
};


