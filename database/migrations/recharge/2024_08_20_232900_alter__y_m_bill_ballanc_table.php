<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterYMBillBallancTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::table('y_m_bill_ballance_tables', function (Blueprint $table) {
        //     $table->decimal('amount', 8, 2)->nullable()->change();
        //     $table->decimal('remainAmount', 8, 2)->nullable()->change();//Ù…Ø¨Ù„Øº Ø§Ù„Ù…Ø³ØªÙÙŠØ¯
        //     $table->integer('mobileType')->nullable()->change();
        //     $table->string('Op_sequenceId')->nullable()->change();
        //     $table->decimal('price', 8, 2)->nullable()->change();
        //     $table->string('Op_transid')->nullable()->change();
        //     $table->bigInteger('Op_ref_id')->nullable()->change();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::dropIfExists('y_m_bill_ballance_tables');

    }
}


