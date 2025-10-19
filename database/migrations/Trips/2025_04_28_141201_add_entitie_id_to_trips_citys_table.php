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
        Schema::table('citiys', function (Blueprint $table) {

            $table->unsignedBigInteger('entity_id')->nullable();
            // Recreate the foreign key constraint
            $table->foreign('entity_id')
                ->references('id')
                ->on(config('ifrs.table_prefix') . 'entities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citiys');
    }
};
