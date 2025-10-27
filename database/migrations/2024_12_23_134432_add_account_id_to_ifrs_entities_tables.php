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
        Schema::table(config('ifrs.table_prefix').'entities', function (Blueprint $table) {
            $table->unsignedBigInteger('account_id')->nullable();
            $table->foreign('account_id')->references('id')->on('accounts');
        });

        Schema::table('accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
        });
        // Schema::table('roles', function (Blueprint $table) {
        //     $table->unsignedBigInteger('entity_id')->nullable();
        //     $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
        // });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(config('ifrs.table_prefix').'entities', function (Blueprint $table) {
            $table->dropColumn('account_id');
        });
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn('entity_id')->nullable();
          
        });
        // Schema::table('roles', function (Blueprint $table) {
        //     $table->dropColumn('entity_id')->nullable();
          
        // });
    }
};


