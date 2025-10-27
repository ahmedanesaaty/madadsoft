<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSabphoneTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sabaphone_models', function (Blueprint $table) {
            $table->enum('area', ['South', 'North'])->default('South');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sabaphone_models');
        // Schema::table('sabaphone_models', function (Blueprint $table) {
        //     $table->enum('area', ['South', 'North'])->default('South');
        // });
    }
}


