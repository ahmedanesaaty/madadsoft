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
       Schema::table('offers', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });

        Schema::table('yemen_net_offers', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });

        Schema::table('you_offers', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });

        Schema::table('why_offers', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });

        Schema::table('sabaphone_models', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });

        Schema::table('y_m_catograys', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });

        Schema::table('aden_net', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
            // Then drop the column
            $table->dropColumn('entity_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('yemen_net_offers', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('you_offers', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('why_offers', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('sabaphone_models', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('y_m_catograys', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('aden_net', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->foreign('entity_id')->on('ifrs_entities')->references('id')
            ->onDelete('restrict')->onUpdate('cascade');
        });
    }
};
