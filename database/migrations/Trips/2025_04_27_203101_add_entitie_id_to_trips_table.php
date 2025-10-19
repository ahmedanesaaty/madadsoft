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
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
                ->onDelete('restrict')->onUpdate('cascade');
        });

        // second table
        Schema::table('ntrips', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
                ->onDelete('restrict')->onUpdate('cascade');
        });



        Schema::table('trips_price', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
                ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('wallet_transaction', function (Blueprint $table) {
            $table->dropForeign(['entitie_id']);

            // Then drop the column
            $table->dropColumn('entitie_id');
        });

        Schema::table('ntrips', function (Blueprint $table) {
            $table->dropForeign(['entitie_id']);

            // Then drop the column
            $table->dropColumn('entitie_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wallet_transaction', function (Blueprint $table) {

            $table->unsignedBigInteger('entitie_id')->nullable();
            // Recreate the foreign key constraint
            $table->foreign('entitie_id')
                ->references('id')
                ->on(config('ifrs.table_prefix') . 'entities');
        });
        // table
        Schema::table('ntrips', function (Blueprint $table) {
            $table->unsignedBigInteger('entitie_id')->nullable();
            // Recreate the foreign key constraint
            $table->foreign('entitie_id')
                ->references('id')
                ->on(config('ifrs.table_prefix') . 'entities');
        });
    }
};
// تعلم التحكم في أعصابك ومشاعرك وأحاسيسك الداخلية والهدوء والرزانة والكلام بالعقل
