<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingTblTable extends Migration {

	public function up()
	{
		Schema::create('cln_Booking_tbl', function(Blueprint $table) {
			$table->increments('id');
			$table->string('BookNumber');
			$table->string('rotation');
			$table->time('fromtime');
			$table->time('to_time');
			$table->decimal('amount');
			$table->decimal('rebate_amount');
			$table->text('notes');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('cln_Booking_tbl');
	}
}


