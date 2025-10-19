<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            // فهارس مركبة لسرعة التصفية والفرز
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_created')) {
                $table->index(['entity_id', 'created_at'], 'idx_wt_entity_created');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_from_contact')) {
                $table->index(['entity_id', 'from_contact'], 'idx_wt_entity_from_contact');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_target')) {
                $table->index(['entity_id', 'target'], 'idx_wt_entity_target');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_alt_target')) {
                $table->index(['entity_id', 'alt_target'], 'idx_wt_entity_alt_target');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_currency')) {
                $table->index(['entity_id', 'currency'], 'idx_wt_entity_currency');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_city')) {
                $table->index(['entity_id', 'city'], 'idx_wt_entity_city');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_status')) {
                $table->index(['entity_id', 'status'], 'idx_wt_entity_status');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_transfer_type')) {
                $table->index(['entity_id', 'transfer_type'], 'idx_wt_entity_transfer_type');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_message_type')) {
                $table->index(['entity_id', 'message_type'], 'idx_wt_entity_message_type');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_reference_number')) {
                $table->index(['reference_number'], 'idx_wt_reference_number');
            }

            // فهارس إضافية لحقول بحث شائعة
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_whats_account')) {
                $table->index(['entity_id', 'whats_account'], 'idx_wt_entity_whats_account');
            }
            if (! $this->hasIndex('whats_transfers', 'idx_wt_entity_rec_mobile')) {
                $table->index(['entity_id', 'rec_mobile'], 'idx_wt_entity_rec_mobile');
            }
        });
    }

    public function down(): void
    {
        Schema::table('whats_transfers', function (Blueprint $table) {
            $indexes = [
                'idx_wt_entity_created',
                'idx_wt_entity_from_contact',
                'idx_wt_entity_target',
                'idx_wt_entity_alt_target',
                'idx_wt_entity_currency',
                'idx_wt_entity_city',
                'idx_wt_entity_status',
                'idx_wt_entity_transfer_type',
                'idx_wt_entity_message_type',
                'idx_wt_reference_number',
                'idx_wt_entity_whats_account',
                'idx_wt_entity_rec_mobile',
            ];
            foreach ($indexes as $name) {
                if ($this->hasIndex('whats_transfers', $name)) {
                    $table->dropIndex($name);
                }
            }
        });
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $sql = "SELECT 1 FROM information_schema.statistics WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1";
        $row = DB::select($sql, [$table, $indexName]);
        return !empty($row);
    }
};


