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
         //
         Schema::table('customer_wallet', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('wallets_commition_setting', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('wallet_transaction', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('customer_multi_wallet', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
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
                  ->on(config('ifrs.table_prefix').'entities');
        });
    }
};
