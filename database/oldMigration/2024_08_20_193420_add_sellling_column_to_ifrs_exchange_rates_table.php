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
        Schema::table('ifrs_exchange_rates', function (Blueprint $table) {
            //
            $table->decimal('selling',6,2)->nullable()->default(0);
            $table->decimal('buying',6,2)->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ifrs_exchange_rates', function (Blueprint $table) {
            //
            $table->dropColumn('selling');
            $table->dropColumn('buying');
        });
    }
};
