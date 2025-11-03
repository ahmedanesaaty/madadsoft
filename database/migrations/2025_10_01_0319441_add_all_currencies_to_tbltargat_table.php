<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (!Schema::hasColumn('tbltargat', 'all_currencies')) {
                $table->boolean('all_currencies')->default(false)->after('all_accounts');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (Schema::hasColumn('tbltargat', 'all_currencies')) {
                $table->dropColumn('all_currencies');
            }
        });
    }
};


