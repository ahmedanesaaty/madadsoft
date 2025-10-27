<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('wa_groups', 'currency_id')) {
            Schema::table('wa_groups', function (Blueprint $table) {
                $table->foreignId('currency_id')
                    ->nullable()
                    ->constrained('currencies') // REFERENCES currencies(id)
                    ->nullOnDelete();           // ON DELETE SET NULL
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('wa_groups', 'currency_id')) {
            Schema::table('wa_groups', function (Blueprint $table) {
                $table->dropConstrainedForeignId('currency_id');
            });
        }
    }
};


