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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id');

            $table->string('mobile',15);
            $table->string('name');
            $table->boolean('active')->nullable()->default(TRUE);
            $table->timestamps();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix') . 'entities')->onDelete('restrict');
            $table->unique(['entity_id', 'mobile'],'entity_mobile_contact_unique');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
