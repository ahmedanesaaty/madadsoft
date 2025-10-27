<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->foreignId('employee_id')
                ->nullable()
                ->after('message_type')
                ->constrained('entity_employees')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            // فهرس مساعد حسب الكيان
            $table->index(['entity_id', 'employee_id'], 'wt_entity_employee_idx');
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $table->dropIndex('wt_entity_employee_idx');
            $table->dropConstrainedForeignId('employee_id'); // يسقط FK + العمود
        });
    }
};
