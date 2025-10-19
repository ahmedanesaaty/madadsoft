<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('currency_exchange_rates', function (Blueprint $table) {
            $table->tinyInteger('company_id')->default(0)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('currency_exchange_rates', function (Blueprint $table) {
            $table->dropColumn('company_id');
        });
    }
};
