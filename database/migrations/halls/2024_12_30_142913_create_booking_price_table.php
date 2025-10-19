<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingPriceTable extends Migration {

	public function up()
	{
		Schema::create('booking_price', function(Blueprint $table) {
			$table->increments('id');
			$table->timestamps();
			$table->datetime('Date');
			$table->decimal('amount');
			$table->decimal('rebate');
			$table->decimal('amountAfterRebate');
			$table->string('notes');
			$table->string('currency');
			$table->enum('book_type', array(''));
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
		});
	}

	public function down()
	{
		Schema::drop('booking_price');
	}
}
