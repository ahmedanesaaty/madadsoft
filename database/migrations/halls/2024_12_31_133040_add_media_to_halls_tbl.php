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
        Schema::table('halls_tbl', function(Blueprint $table) {
			$table->string('about_halls')->nullable()->change();
			$table->string('notes')->nullable()->change();
			$table->longText('condation')->nullable()->change();
			$table->string('photo')->nullable()->change();
			$table->string('gallery')->nullable();
			$table->string('videos')->nullable();
			
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('halls_tbl', function (Blueprint $table) {
            //
        });
    }
};
