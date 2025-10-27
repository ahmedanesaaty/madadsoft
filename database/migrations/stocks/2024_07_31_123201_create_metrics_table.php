<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateMetricsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('metrics', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // Ù†ÙØ³ ØªØ¹Ø±ÙŠÙØ§ØªÙƒØŒ Ø¨Ø¯ÙˆÙ† Ø£ÙŠ ØªØºÙŠÙŠØ± Ø¬ÙˆÙ‡Ø±ÙŠ
            $table->unsignedBigInteger('user_id')->unsigned()->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->string('name');
            $table->string('symbol');

            // âœ… Ø¥Ø²Ø§Ù„Ø© onUpdate('restrict') Ù„Ø£Ù†Ù‡Ø§ Ù„Ø§ ØªØ¹Ù…Ù„ Ø¹Ù„Ù‰ SQL Server
            $table->foreign('user_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix').'accounts');

            // ØªØ¨Ù‚Ù‰ ÙƒÙ…Ø§ Ù‡ÙŠ (Ù„Ùˆ Ø£Ø±Ø¯Øª Ù„Ø§Ø­Ù‚Ù‹Ø§ set nullØŒ ÙØ¹Ù‘Ù„ Ø§Ù„Ø³Ø·Ø± ØªØ¹Ù„ÙŠÙ‚Ù‹Ø§ Ø­Ø³Ø¨ Ø­Ø§Ø¬ØªÙƒ ÙˆÙ‡Ùˆ Ù…Ø¯Ø¹ÙˆÙ… Ø¹Ù„Ù‰ SQL Server Ù„Ø£Ù†Ù‡ Ù„ÙŠØ³ Ø¹Ù„Ø§Ù‚Ø© Ø°Ø§ØªÙŠØ©)
            $table->foreign('entity_id')
                  ->references('id')
                  ->on(config('ifrs.table_prefix').'entities');
                  // ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('metrics');
    }
}


