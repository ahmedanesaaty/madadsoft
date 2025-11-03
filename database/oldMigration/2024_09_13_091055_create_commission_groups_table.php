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
        Schema::create('commission_groups', function (Blueprint $table) {
            $table->id();
       //     $table->boolean('personal_team')->default(true);
       $table->string("name");
       $table->tinyInteger('commission_type')->default(1); //1 import ,2 export
       $table->json("commission_table");
       $table->decimal('big_amount_percent',7,5)->default(0);
       $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_groups');
    }
};
