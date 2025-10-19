<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('wa_group_members')) {
            Schema::create('wa_group_members', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('entity_id')->index();      
                $table->unsignedBigInteger('group_id')->index();       
                $table->string('member_jid', 191)->index();            
                $table->string('member_id_clean', 191)->nullable()->index(); 
                $table->string('member_name', 191)->nullable();
                $table->boolean('active')->default(true);
                $table->string('notes', 255)->nullable();
                $table->timestamps();
                
                // منع التكرار داخل نفس المجموعة/الكيان
                $table->unique(['entity_id', 'group_id', 'member_jid'], 'uq_entity_group_member');
            });
        }
    }

    public function down(): void
    {
        // لا إسقاط (أو يمكنك إسقاط الجدول عند الحاجة)
        // Schema::dropIfExists('wa_group_members');
    }
};
