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
        Schema::table(config('ifrs.table_prefix').'transactions', function (Blueprint $table) {
            $table->tinyInteger('doc_type')->nullable();

            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(config('ifrs.table_prefix').'transactions', function (Blueprint $table) {
            //
            $table->dropColumn('doc_type');

        });
    }
};


