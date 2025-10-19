<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // عدّل اسم الجدول إذا يختلف عندك
        Schema::table('tbltargat', function (Blueprint $table) {
            if (!Schema::hasColumn('tbltargat', 'currency_id')) {
                $table->foreignId('currency_id')
                    ->nullable()
                    ->constrained('currencies')
                    ->nullOnDelete()
                    ->after('all_currencies')
                    ->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (Schema::hasColumn('tbltargat', 'currency_id')) {
                $table->dropConstrainedForeignId('currency_id');
            }
        });
    }
};
