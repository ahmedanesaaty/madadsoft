<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateItemCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('item_categories', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
           // $table->integer('parent_id')->nullable()->index();
            // $table->integer('lft')->nullable()->index();
            // $table->integer('rgt')->nullable()->index();
            // $table->integer('depth')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->string('name');
            $table->string('code', 3);
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');

            /*
             * This field is for scoping categories, use it if you
             * want to store multiple nested sets on the same table
             */
        //    $table->string('belongs_to')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('item_categories');
    }
}


