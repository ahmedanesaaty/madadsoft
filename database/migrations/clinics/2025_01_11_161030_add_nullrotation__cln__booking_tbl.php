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
            $table->string('rotation')->nullable()->change();
            $table->boolean('has_shift_2')->nullable()->change();
           
		});
        Schema::table('booking_user_tbl', function(Blueprint $table) {
            $table->string('rotation')->nullable()->change();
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


