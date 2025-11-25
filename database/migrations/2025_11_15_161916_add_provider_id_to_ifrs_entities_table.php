<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ifrs_entities', function (Blueprint $table) {
            // عمود المزود: يسمح بالقيمة NULL (يعني كيان بدون مزود معيّن)
            $table->unsignedBigInteger('provider_id')
                ->nullable()
                ->after('account_id'); // لو ما عندك account_id احذف ->after(...)

            // ربط بالمزودين
            $table->foreign('provider_id')
                ->references('id')
                ->on('providers')
                ->onDelete('set null'); // لو انحذف المزود يرجع provider_id = NULL
        });
    }

    public function down(): void
    {
        Schema::table('ifrs_entities', function (Blueprint $table) {
            // حذف قيد المفتاح الأجنبي ثم العمود
            $table->dropForeign(['provider_id']);
            $table->dropColumn('provider_id');
        });
    }
};
