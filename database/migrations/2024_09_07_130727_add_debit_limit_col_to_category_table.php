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
        Schema::table( 
        config('ifrs.table_prefix').'categories', function (Blueprint $table) {
            //
            $table->decimal('debit_limit',8,2)->default(0);
            $table->boolean('is_debit_limited')->nullable()->default(false);


            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(  config('ifrs.table_prefix').'categories', function (Blueprint $table) {
            //
            $table->dropColumn('debit_limit');
           $table->dropColumn('is_debit_limited');


        });
    }
};


