<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // تكبير حقل العملة من 10 إلى 50 حرف
            $table->string('currency', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->string('currency', 10)->nullable()->change();
        });
    }
};
