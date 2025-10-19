<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up()
    // {
    //     Schema::table('offers', function (Blueprint $table) {
    //         $table->dropForeign('entitie_id');
    //         $table->dropColumn('entitie_id');
    //     });

    //     Schema::table('you_offers', function (Blueprint $table) {
    //         $table->dropForeign('entitie_id');
    //         $table->dropColumn('entitie_id');
    //     });

    //     Schema::table('why_offers', function (Blueprint $table) {
    //         $table->dropForeign('entitie_id');
    //         $table->dropColumn('entitie_id');
    //     });

    //     Schema::table('sabaphone_models', function (Blueprint $table) {
    //         $table->dropForeign('entitie_id');
    //         $table->dropColumn('entitie_id');
    //     });

    //     Schema::table('y_m_catograys', function (Blueprint $table) {
    //         $table->dropForeign('entitie_id');
    //         $table->dropColumn('entitie_id');
    //     });
        
    // }

    // public function down()
    // {
    //     Schema::table('offers', function (Blueprint $table) {
    //         $table->unsignedBigInteger('entitie_id'); // Define the column type again for rollback
    //         // $table->foreign('entitie_id')->on('ifrs_entities')->references('id');
    //         //     ->onDelete('restrict')->onUpdate('cascade');
    //     });

    //     Schema::table('you_offers', function (Blueprint $table) {
    //         $table->unsignedBigInteger('entitie_id'); // Define the column type again for rollback
    //     });

    //     Schema::table('why_offers', function (Blueprint $table) {
    //         $table->unsignedBigInteger('entitie_id'); // Define the column type again for rollback
    //     });

    //     Schema::table('sabaphone_models', function (Blueprint $table) {
    //         $table->unsignedBigInteger('entitie_id'); // Define the column type again for rollback
    //     });

    //     Schema::table('y_m_catograys', function (Blueprint $table) {
    //         $table->unsignedBigInteger('entitie_id');
    //     });
    // }
};
