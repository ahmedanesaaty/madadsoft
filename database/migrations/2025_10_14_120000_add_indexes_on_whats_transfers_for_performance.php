<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $objName  = 'dbo.whats_transfers';     // للاستخدام في OBJECT_ID/COL_LENGTH
        $tblName  = '[dbo].[whats_transfers]'; // للاستخدام في CREATE/DROP INDEX

        // اسم الفهرس => أعمدته
        $indexes = [
            'idx_wt_entity_created'        => ['entity_id', 'created_at'],
            'idx_wt_entity_from_contact'   => ['entity_id', 'from_contact'],
            'idx_wt_entity_target'         => ['entity_id', 'target'],
            'idx_wt_entity_alt_target'     => ['entity_id', 'alt_target'],
            'idx_wt_entity_currency'       => ['entity_id', 'currency'],
            'idx_wt_entity_city'           => ['entity_id', 'city'],
            'idx_wt_entity_status'         => ['entity_id', 'status'],
            'idx_wt_entity_transfer_type'  => ['entity_id', 'transfer_type'],
            'idx_wt_entity_message_type'   => ['entity_id', 'message_type'],
            'idx_wt_reference_number'      => ['reference_number'],
            'idx_wt_entity_whats_account'  => ['entity_id', 'whats_account'],
            'idx_wt_entity_rec_mobile'     => ['entity_id', 'rec_mobile'],
        ];

        foreach ($indexes as $name => $cols) {
            // حارس الأعمدة: لا تنشئ الفهرس إن كان عمود مفقود
            $colGuards = array_map(fn($c) => "COL_LENGTH('{$objName}', '{$c}') IS NOT NULL", $cols);
            $guardExpr = implode(' AND ', $colGuards);

            // قائمة الأعمدة بصيغة [col],[col2]
            $colsSql = implode(', ', array_map(fn($c) => '['.$c.']', $cols));

            $sql = "
IF {$guardExpr}
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM sys.indexes
        WHERE name = N'{$name}'
          AND object_id = OBJECT_ID(N'{$objName}')
    )
        CREATE INDEX [{$name}] ON {$tblName} ({$colsSql});
END
";
            DB::unprepared($sql);
        }
    }

    public function down(): void
    {
        $objName  = 'dbo.whats_transfers';
        $tblName  = '[dbo].[whats_transfers]';

        $indexNames = [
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

        foreach ($indexNames as $name) {
            $sql = "
IF EXISTS (
    SELECT 1
    FROM sys.indexes
    WHERE name = N'{$name}'
      AND object_id = OBJECT_ID(N'{$objName}')
)
    DROP INDEX [{$name}] ON {$tblName};
";
            DB::unprepared($sql);
        }
    }
};
