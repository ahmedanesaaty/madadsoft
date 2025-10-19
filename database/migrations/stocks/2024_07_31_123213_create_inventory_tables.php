<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
class CreateInventoryTables extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('metric_id');
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->tinyInteger('item_type')->default(1); //1 product,2 service
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('cost',8,2)->nullable()->default(0);
            $table->decimal('price',8,2)->nullable()->default(0);
            $table->unsignedBigInteger('tax_id')->nullable();

            $table->foreign('category_id')->references('id')->on('item_categories')
                ->onUpdate('restrict')
                ->onDelete('set null');
            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts')
                ->onUpdate('restrict')
                ->onDelete('set null');
            $table->foreign('metric_id')->references('id')->on('metrics')
                ->onUpdate('restrict')
                ->onDelete('cascade');
                $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');

        });

        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedBigInteger('user_id')->unsigned()->nullable();
            $table->unsignedBigInteger('item_id')->unsigned();
            $table->unsignedBigInteger('location_id')->unsigned();
            $table->decimal('quantity', 8, 2)->default(0);
            $table->unsignedBigInteger('entity_id')->nullable();

            // $table->string('aisle')->nullable();
            // $table->string('row')->nullable();
            // $table->string('bin')->nullable();

            /*
             * This allows only one inventory stock
             * to be created on a single location
             */
            $table->unique(['item_id', 'location_id']);

            $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts')
                ->onUpdate('restrict')
                ->onDelete('set null');

            $table->foreign('item_id')->references('id')->on('items')
                ->onUpdate('restrict')
                ->onDelete('cascade');

            $table->foreign('location_id')->references('id')->on('stock_locations')
                ->onUpdate('restrict')
                ->onDelete('cascade');
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');

        });

        // Schema::create('inventory_stock_movements', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        //     $table->softDeletes();

        //     $table->unsignedBigInteger('stock_id')->unsigned();
        //     $table->unsignedBigInteger('user_id')->unsigned()->nullable();
        //     $table->decimal('before', 8, 2)->default(0);
        //     $table->decimal('after', 8, 2)->default(0);
        //     $table->decimal('cost', 8, 2)->default(0)->nullable();
        //     $table->string('reason')->nullable();

        //     $table->foreign('stock_id')->references('id')->on('inventory_stocks')
        //         ->onUpdate('restrict')
        //         ->onDelete('cascade');

        //     $table->foreign('user_id')->references('id')->on(config('ifrs.table_prefix').'accounts')
        //         ->onUpdate('restrict')
        //         ->onDelete('set null');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Schema::dropIfExists('inventory_stock_movements');
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('items');
    }
}
// لاتحاول أنك تكسب رضاها أبرار يشتي لها رجال حازق
