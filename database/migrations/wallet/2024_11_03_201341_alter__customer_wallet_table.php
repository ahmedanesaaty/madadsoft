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
        Schema::table('customer_wallet', function (Blueprint $table) {
        $table->string('nationality')->nullable();
        $table->string('gender')->nullable();
        $table->string('identical_no')->nullable();
        $table->dateTime('identical_date')->nullable();
        $table->string('identical_image')->nullable();
        $table->boolean('photo_skip')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_wallet');
    }
};
