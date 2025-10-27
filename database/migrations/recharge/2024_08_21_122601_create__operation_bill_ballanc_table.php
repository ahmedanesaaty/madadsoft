<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationBillBallancTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('_operation_bill_ballanc', function (Blueprint $table) {
            $table->id();
            $table->string('Op_type');//Ø­Ø§Ù„Ø© Ø§Ù„Ø·Ù„Ø¨
            $table->string('Op_resultCode');//Ø­Ø§Ù„Ø© Ø§Ù„Ø·Ù„Ø¨
            $table->string('Op_resultDesc');
            $table->string('mobile');//Ø­Ø§Ù„Ø© Ø§Ù„Ø·Ù„Ø¨
            $table->decimal('amount', 8, 2)->nullable();
            $table->decimal('remainAmount', 8, 2)->nullable();//Ù…Ø¨Ù„Øº Ø§Ù„Ù…Ø³ØªÙÙŠØ¯
            $table->integer('mobileType')->nullable();
            $table->string('Op_sequenceId')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->string('Op_transid')->nullable();
            $table->bigInteger('Op_ref_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('_operation_bill_ballanc');
    }
}


