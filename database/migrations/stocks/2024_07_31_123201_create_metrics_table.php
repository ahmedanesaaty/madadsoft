<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateMetricsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('metrics', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('user_id')->unsigned()->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('name');
            $table->string('symbol');
            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts')->onUpdate('restrict');
          
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
                //->onDelete('set null')
                ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('metrics');
    }
}
