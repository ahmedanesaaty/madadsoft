<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClinicTblTable extends Migration {

	public function up()
	{
		Schema::create('clinic_tbl', function(Blueprint $table) {
			$table->increments('id');
			$table->string('clinic_name');
			$table->string('doctor_name');
			$table->string('phone');
			$table->string('Address');
			$table->mediumText('notes');
			$table->string('image');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
			$table->timestamps();
		});
	}


	public function down()
	{
		Schema::drop('clinic_tbl');
	}
}


