<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('tblcurrency_rates')) {
            Schema::create('tblcurrency_rates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('entity_id')->index();
                $table->unsignedBigInteger('currency_id')->index();
                $table->decimal('rate', 18, 6);
                $table->timestamps();
                $table->index(['entity_id', 'currency_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tblcurrency_rates');
    }
};
