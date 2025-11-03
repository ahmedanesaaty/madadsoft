<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ðŸ‘ˆ Ù„Ùˆ Ø§Ù„Ø¬Ø¯ÙˆÙ„ Ù…ÙˆØ¬ÙˆØ¯ Ø£ØµÙ„Ø§Ù‹ØŒ Ø§Ø¹ØªØ¨Ø± Ø§Ù„Ù…Ø§ÙŠØºØ±ÙŠØ´Ù† Ù†Ø§Ø¬Ø­ ÙˆØªØ¬Ø§ÙˆØ² Ø§Ù„Ø¥Ù†Ø´Ø§Ø¡
        if (Schema::hasTable('wa_groups')) {
            return;
        }

        Schema::create('wa_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id');

            $table->string('group_jid', 191);
            $table->string('group_name');
            $table->string('account_name', 191)->nullable();
            $table->string('account_msisdn', 32)->nullable();
            $table->unsignedTinyInteger('transfer_type')->nullable();
            $table->string('currency', 12)->nullable();
            $table->string('entity_name', 191)->nullable();
            $table->boolean('allow_in_group')->nullable()->default(FALSE);
            $table->boolean('active')->nullable()->default(TRUE);

            $table->timestamps();
 
            $table->foreign('entity_id')
                ->references('id')
                ->on(config('ifrs.table_prefix') . 'entities')
                ;

            $table->unique(['entity_id', 'group_jid'], 'entity_group_unique');
        });
    }

    public function down(): void
    {
        // ðŸ‘ˆ Ø§Ø­Ø°Ù ÙÙ‚Ø· Ø¥Ø°Ø§ Ù…ÙˆØ¬ÙˆØ¯
        if (Schema::hasTable('wa_groups')) {
            Schema::drop('wa_groups');
        }
    }
};


