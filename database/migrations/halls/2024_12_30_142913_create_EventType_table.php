<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventTypeTable extends Migration {

	public function up()
	{
		Schema::create('EventType', function(Blueprint $table) {
			$table->increments('id');
			$table->timestamps();
			$table->uuid('uuid', 20);
			$table->string('type');
			$table->string('notes');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
		});
	}

	public function down()
	{
		Schema::drop('EventType');
	}
}
