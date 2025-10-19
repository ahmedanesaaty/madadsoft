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

            // من السيرفر
            $table->string('customer_jid', 191);
            $table->string('customer_name');
            $table->string('customer_number', 64)->nullable();

            // ارتباطات/خصائص
            $table->string('account_name', 191)->nullable();
            $table->unsignedTinyInteger('transfer_type')->nullable(); // 1 قبض - 2 توريد
            $table->string('currency', 12)->nullable();
            $table->string('entity_name', 191)->nullable();

            // تراخيص/حالة
            $table->boolean('allow_in_private')->nullable()->default(FALSE);
            $table->boolean('active')->nullable()->default(TRUE);

            $table->timestamps();

            $table->foreign('entity_id')
                ->references('id')
                ->on(config('ifrs.table_prefix') . 'entities')
                ->onDelete('restrict');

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
