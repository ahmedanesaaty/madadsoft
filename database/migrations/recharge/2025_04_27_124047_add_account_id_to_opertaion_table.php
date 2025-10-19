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
        // Schema::table('_operation_bill_ballanc', function (Blueprint $table) {
        //     // $table->unsignedBigInteger('Account_id');
        //     $table->foreignId('Account_id')->references('id')->on('ifrs_accounts');

        //     $table->unsignedBigInteger('currency_id')->nullable()->default(1);
        //     $table->foreign('currency_id')->references('id')
        //     ->on(config('ifrs.table_prefix').'currencies')->onDelete('restrict');

        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('_operation_bill_ballanc', function (Blueprint $table) {

        });
    }
};
