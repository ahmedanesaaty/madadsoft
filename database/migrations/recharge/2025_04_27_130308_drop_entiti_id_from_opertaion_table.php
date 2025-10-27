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
        // Schema::table('_operation_bill_ballanc', function (Blueprint $table) {
        //     $table->dropForeign(['entitie_id']);

        //     // Then drop the column
        //     $table->dropColumn('entitie_id');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('_operation_bill_ballanc', function (Blueprint $table) {

        //     $table->unsignedBigInteger('entitie_id')->nullable();

        //     // Recreate the foreign key constraint
        //     $table->foreign('entitie_id')
        //           ->references('id')
        //           ->on(config('ifrs.table_prefix').'entities');
        // });
    }
};


