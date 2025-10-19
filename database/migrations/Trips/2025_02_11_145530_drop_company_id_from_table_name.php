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
        // Schema::table('new_trips', function (Blueprint $table) {
        //     $table->dropForeign(['company_id']);
        //     // Drop the column
        //     $table->dropColumn('company_id');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('new_trips', function (Blueprint $table) {
        //     $table->foreignId('company_id')->constrained();
        // });
    }
};
