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
        Schema::table('booking_price', function (Blueprint $table) {
            $table->unsignedInteger('hall_id')->after('id');
            $table->foreign('hall_id')
                  ->on('halls_tbl')
                  ->references('id')
                  ->onDelete('restrict')->onUpdate('cascade');
        });
    }
    // $table->foreign('entitie_id')->on('ifrs_entities')->references('id')->onDelete('restrict')->onUpdate('cascade');

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_price', function (Blueprint $table) {
            // $table->dropForeign(['hall_id']);
            // $table->dropColumn('hall_id');
        });
    }
};
