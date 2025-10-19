<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        $entitiesTable = config('ifrs.table_prefix') . 'entities';

        Schema::create('whats_sessions', function (Blueprint $table) use ($entitiesTable) {
            $table->id();

        
            $table->foreignId('entity_id');

     
            $table->string('person_name', 191);           // اسم الشخص
            $table->string('session_name', 191)->unique(); // اسم الجلسة e_{entity}__wa_{user}
            $table->boolean('is_connected')->default(false); // متصل؟ 0/1

         
            $table->timestamps();

            $table->foreign('entity_id')
                  ->references('id')
                  ->on($entitiesTable)
                  ->onDelete('restrict');

           
            $table->index('entity_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whats_sessions');
    }
};
