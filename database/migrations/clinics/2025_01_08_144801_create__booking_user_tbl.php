<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_user_tbl', function (Blueprint $table) {
            $table->increments('id');
			$table->string('pation_name');
			$table->string('booktype');
			$table->string('rotation');
			$table->time('time');
			$table->date('date');
			$table->decimal('amount');
			$table->text('notes');
			$table->string('payment_code');
            // $table->unsignedInteger('insurance_type');
            $table->unsignedInteger('clinic_id');
            $table->foreign('clinic_id')->references('id')->on('clinic_tbl')
            ->onDelete('restrict')
            ->onUpdate('cascade');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_user_tbl');
    }
};
