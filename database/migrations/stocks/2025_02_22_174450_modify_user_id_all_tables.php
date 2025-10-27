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
        Schema::table('metrics', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 
            
            $table->foreign('user_id')->references('id')->on('accounts');
        });

        Schema::table('items', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 
            
            $table->foreign('user_id')->references('id')->on('accounts');
        });

        Schema::table('stocks', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 
            
            $table->foreign('user_id')->references('id')->on('accounts');
        });

        Schema::table('stock_docs', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 
            
            $table->foreign('user_id')->references('id')->on('accounts');
        });
      

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('metrics', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 

           
            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts');
        });

        Schema::table('items', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 

           
            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts');
        });

        Schema::table('stocks', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 

           
            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts');
        });

        Schema::table('stock_docs', function (Blueprint $table) {
           
            $table->dropForeign(['user_id']); 

           
            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts');
        });


    }
};


