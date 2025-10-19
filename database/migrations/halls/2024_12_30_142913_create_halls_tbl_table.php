<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHallsTblTable extends Migration {

	public function up()
	{
		Schema::create('halls_tbl', function(Blueprint $table) {
			$table->increments('id');
			$table->string('name');
			$table->string('address');
			$table->string('mobile');
			$table->string('contact_person');
			$table->string('about_halls');
			$table->string('notes');
			$table->longText('condation');
			$table->string('photo');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('halls_tbl');
	}
}
