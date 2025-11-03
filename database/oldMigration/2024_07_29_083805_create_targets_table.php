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
        Schema::create('targets', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('mobile')->nullable();
            $table->string('address')->nullable();
            // $table->foreignId('entity_id');
            $table->string('discription')->nullable();
            $table->foreignId('account_id')->unique()->nullable();
            $table->foreignId('district_id')->nullable();
            $table->boolean('active')->nullable()->default(TRUE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('targets');
    }
};
