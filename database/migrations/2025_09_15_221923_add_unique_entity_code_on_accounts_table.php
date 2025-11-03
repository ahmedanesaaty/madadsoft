<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Accounts\Account as AccountModel;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $table = (new AccountModel)->getTable();

        Schema::table($table, function (Blueprint $t) use ($table) {
            // ÙŠÙ…Ù†Ø¹ ØªÙƒØ±Ø§Ø± Ù†ÙØ³ Ø±Ù‚Ù… Ø§Ù„Ø­Ø³Ø§Ø¨ Ø¯Ø§Ø®Ù„ Ù†ÙØ³ Ø§Ù„Ù€ entity
            $t->unique(['entity_id', 'code'], $table . '_entity_code_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $table = (new AccountModel)->getTable();

        Schema::table($table, function (Blueprint $t) use ($table) {
            $t->dropUnique($table . '_entity_code_unique');
        });
    }
};


