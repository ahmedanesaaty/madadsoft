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
        // Schema::table('sell_buy_currencies', function (Blueprint $table) {
           
        //     $table->unsignedInteger('doc_id')->default(0)->nullable();
        // });

        Schema::table(config('ifrs.table_prefix').'transactions', function (Blueprint $table) {
            $table->unsignedInteger('doc_id')->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('sell_buy_currencies', function (Blueprint $table) {
        //     $table->dropColumn('doc_id');
        // });

        Schema::table(config('ifrs.table_prefix').'transactions', function (Blueprint $table) {
               $table->dropColumn('doc_id');
        });
    }
};


