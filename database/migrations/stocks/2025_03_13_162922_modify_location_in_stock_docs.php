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
        // Schema::table('stock_docs', function (Blueprint $table) {
        //     $table->dropForeign(['location_id']);
        //     $table->foreign('location_id')->references('id')->on('stock_locations');

        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('stock_docs', function (Blueprint $table) {
        //     $table->foreign('location_id')->references('id')->on('stock_locations');
        //     $table->dropForeign(['location_id']);
        // });
    }
};


