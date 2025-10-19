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
        Schema::create('Insurance', function(Blueprint $table) {
			$table->increments('id');
			$table->uuid('uuid', 20);
			$table->string('type');
			$table->mediumText('notes');
			$table->unsignedInteger('hall_id');
			$table->foreign('hall_id')->references('id')->on('halls_tbl')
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
        Schema::drop('Insurance');
    }
};
