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
        config('ifrs.table_prefix') . 'entities',
        function (Blueprint $table) {
            $table->unsignedBigInteger('ex_com_group')->nullable();
            $table->unsignedBigInteger('im_com_group')->nullable();
            $table->json("ex_amount_table")->nullable();
            $table->json("im_amount_table")->nullable();
            $table->foreign('ex_com_group')->references('id')->on("commission_groups")->onDelete('restrict');
            $table->foreign('im_com_group')->references('id')->on("commission_groups")->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(config('ifrs.table_prefix') . 'entities', function (Blueprint $table) {
            //
            $table->dropColumn('ex_com_group');
            $table->dropColumn('im_com_group');
            $table->dropColumn('ex_amount_table');
            $table->dropColumn('im_amount_table');


        });
    }
};
