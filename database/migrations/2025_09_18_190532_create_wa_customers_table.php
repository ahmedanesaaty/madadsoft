<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wa_customers')) {
            return;
        }

        Schema::create('wa_customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id');

            // Ù…Ù† Ø§Ù„Ø³ÙŠØ±ÙØ±
            $table->string('customer_jid', 191);
            $table->string('customer_name');
            $table->string('customer_number', 64)->nullable();

            // Ø§Ø±ØªØ¨Ø§Ø·Ø§Øª/Ø®ØµØ§Ø¦Øµ
            $table->string('account_name', 191)->nullable();
            $table->unsignedTinyInteger('transfer_type')->nullable(); // 1 Ù‚Ø¨Ø¶ - 2 ØªÙˆØ±ÙŠØ¯
            $table->string('currency', 12)->nullable();
            $table->string('entity_name', 191)->nullable();

            // ØªØ±Ø§Ø®ÙŠØµ/Ø­Ø§Ù„Ø©
            $table->boolean('allow_in_private')->nullable()->default(FALSE);
            $table->boolean('active')->nullable()->default(TRUE);

            $table->timestamps();

            $table->foreign('entity_id')
                ->references('id')
                ->on(config('ifrs.table_prefix') . 'entities')
                ;

            $table->unique(['entity_id', 'customer_jid'], 'entity_customer_unique');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('wa_customers')) {
            Schema::drop('wa_customers');
        }
    }
};


