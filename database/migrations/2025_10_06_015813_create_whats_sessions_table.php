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

     
            $table->string('person_name', 191);           // Ø§Ø³Ù… Ø§Ù„Ø´Ø®Øµ
            $table->string('session_name', 191)->unique(); // Ø§Ø³Ù… Ø§Ù„Ø¬Ù„Ø³Ø© e_{entity}__wa_{user}
            $table->boolean('is_connected')->default(false); // Ù…ØªØµÙ„ØŸ 0/1

         
            $table->timestamps();

            $table->foreign('entity_id')
                  ->references('id')
                  ->on($entitiesTable)
                  ;

           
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


