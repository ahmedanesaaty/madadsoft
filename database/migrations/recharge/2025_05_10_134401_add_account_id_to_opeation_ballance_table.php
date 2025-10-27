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
         Schema::table('_operation_bill_ballanc', function (Blueprint $table) {
          $table->unsignedBigInteger('Account_id')->nullable();
          $table->foreign('Account_id')->references('id')->on('ifrs_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_operation_bill_ballanc');
    }
};


