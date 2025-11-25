<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // ✅ إضافة عمود account_id بعد entity_id
            $table->unsignedBigInteger('account_id')
                ->nullable()
                ->after('entity_id');

            // ✅ فهرس + مفتاح أجنبي للحساب من جدول tbl_accounts
            $table->foreign('account_id', 'wt_account_fk')
                ->references('id')
                ->on('tbl_accounts')
                ->nullOnDelete(); // لو انحذف الحساب يخليها NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            
            $table->dropForeign('wt_account_fk');
            $table->dropColumn('account_id');
        });
    }
};
