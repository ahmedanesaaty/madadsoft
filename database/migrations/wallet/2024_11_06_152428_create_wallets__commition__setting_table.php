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
        Schema::create('wallets_commition_setting', function (Blueprint $table) {
            $table->id();
            $table->float('min_amount')->nullable()->default(0);//أقل مبلغ للعموله
            $table->float('max_amount')->nullable()->default(0);//أكثر مبلغ للعموله
            $table->float('com_amount')->nullable()->default(0);// مبلغ للعموله
            $table->longText('notes')->nullable();// ملاحظات
            $table->float('comm_wallet_ballance')->nullable()->default(0);//اجمالي العمولات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets_commition_setting');
    }
};
