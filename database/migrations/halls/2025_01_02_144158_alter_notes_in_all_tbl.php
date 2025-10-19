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

        // Add hall_id to booking_price table
        Schema::table('booking_price', function (Blueprint $table) {
            $table->string('notes')->nullable()->change();
            // $table->integer('uuid')->change();
        });
        Schema::table('Insurance', function (Blueprint $table) {
            $table->string('notes')->nullable()->change();
            // $table->integer('uuid')->change();
        });

        // Add hall_id to booking_condation table
        Schema::table('booking_condation', function (Blueprint $table) {
            $table->string('notes')->nullable()->change();
            $table->integer('uuid')->change();
        });

        // Add hall_id to EventType table
        Schema::table('EventType', function (Blueprint $table) {
            $table->string('notes')->nullable()->change();
            $table->integer('uuid')->change();
        });
        // Add hall_id to EventType table
        Schema::table('halls_tbl', function (Blueprint $table) {
            $table->string('notes')->nullable()->change();
            // $table->integer('uuid')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('all_tbl', function (Blueprint $table) {
        //     //
        // });
    }
};
