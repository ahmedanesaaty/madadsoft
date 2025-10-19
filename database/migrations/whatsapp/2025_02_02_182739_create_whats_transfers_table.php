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
        Schema::create('whats_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id');
           
            $table->string('from_contact')->nullable();
            $table->string('whats_account')->nullable();
            $table->decimal('amount',10,3)->default(0);
            $table->string('rec_name')->nullable();
            $table->string('rec_mobile')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('target')->nullable();
            $table->string('currency')->nullable();
            $table->string('city')->nullable();
            $table->string('note')->nullable();
            $table->string('org_msg')->nullable();


            $table->timestamps();
            $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix') . 'entities')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whats_transfers');
    }
};
