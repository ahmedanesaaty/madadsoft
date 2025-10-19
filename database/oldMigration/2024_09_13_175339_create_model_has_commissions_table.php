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
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->morphs('comsionable');
            $table->unsignedBigInteger('exp_com_group');
            $table->unsignedBigInteger('imp_com_group')->nullable();
            $table->json("exp_commission_table")->nullable();
            $table->json("imp_commission_table")->nullable();
            $table->decimal('exp_amount_percent',7,5)->default(0);
            $table->decimal('imp_amount_percent',7,5)->default(0);
            $table->foreign('exp_com_group')->references('id')->on("commission_groups")->onDelete('restrict');
            $table->foreign('imp_com_group')->references('id')->on("commission_groups")->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
