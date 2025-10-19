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
			$table->unsignedInteger('clinic_id')->after('id');
            $table->foreign('clinic_id')->references('id')->on('clinic_tbl')
            ->onDelete('restrict')
            ->onUpdate('cascade');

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
