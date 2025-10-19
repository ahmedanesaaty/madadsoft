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
        Schema::table('in_transfers', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('target_id')->nullable();
            $table->unsignedBigInteger('docId')->nullable();
            $table->string('ref_doc')->nullable();



            $table->foreign('target_id')->references('id')->on('targets')//->onDelete('restrict')
            ;


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('in_transfers', function (Blueprint $table) {
            //
            $table->dropColumn('target_id');
            $table->dropColumn('docId');
            $table->dropColumn('ref_doc');
        });
    }
};
