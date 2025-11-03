<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('currency_commissions')) {
            Schema::create('currency_commissions', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('entity_id')->index();
                $table->unsignedTinyInteger('transfer_type');
                $table->boolean('all_currencies')->default(false);
                $table->unsignedBigInteger('currency_id')->default(0)->index();

                $table->decimal('amount_min', 18, 3);
                $table->decimal('amount_max', 18, 3);
                $table->decimal('commission_amount', 18, 3);

                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['entity_id', 'transfer_type', 'currency_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('currency_commissions')) {
            Schema::drop('currency_commissions');
        }
    }
};
