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
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->string('name');
            $table->string('contact_name')->nullable();
            $table->string('contact_phone');
            $table->string('address')->nullable();
            $table->unsignedBigInteger('account_id');
            $table->string('taxNo')->unique();
            $table->string('crn')->nullable();
            $table->tinyInteger('party_type')->default(1); //1 customer,2 supplier
            $table->foreign('account_id')->references('id')->on(config('ifrs.table_prefix').'accounts')->onDelete('restrict');
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parties');
    }
};
