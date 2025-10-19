<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function fkMissing(string $table, string $fkName): bool
    {
        $db = DB::getDatabaseName();
        return ! DB::selectOne(
            "SELECT 1 FROM information_schema.table_constraints
             WHERE constraint_schema=? AND table_name=? AND constraint_name=?",
            [$db, $table, $fkName]
        );
    }

    private function indexMissing(string $table, string $index): bool
    {
        $db = DB::getDatabaseName();
        return ! DB::selectOne(
            "SELECT 1 FROM information_schema.statistics
             WHERE table_schema=? AND table_name=? AND index_name=?",
            [$db, $table, $index]
        );
    }

    public function up(): void
    {
        $ifrsEntities = config('ifrs.table_prefix', 'ifrs_') . 'entities';

        // ===== wa_groups =====
        if (Schema::hasTable('wa_groups')) {
            Schema::table('wa_groups', function (Blueprint $t) {
                if (!Schema::hasColumn('wa_groups', 'entity_id'))   $t->unsignedBigInteger('entity_id')->nullable()->after('id');
                if (!Schema::hasColumn('wa_groups', 'group_jid'))   $t->string('group_jid',191)->nullable()->after('entity_id');
                if (!Schema::hasColumn('wa_groups', 'group_name'))  $t->string('group_name',191)->nullable()->after('group_jid');
            });

            // FK باسم فريد لتفادي 121
            if ($this->fkMissing('wa_groups', 'fk_wa_groups_entity_20250918')) {
                Schema::table('wa_groups', function (Blueprint $t) use ($ifrsEntities) {
                    $t->foreign('entity_id', 'fk_wa_groups_entity_20250918')
                      ->references('id')->on($ifrsEntities)->restrictOnDelete();
                });
            }

            // UNIQUE(entity_id, group_jid)
            if ($this->indexMissing('wa_groups', 'entity_group_unique')) {
                Schema::table('wa_groups', function (Blueprint $t) {
                    $t->unique(['entity_id','group_jid'], 'entity_group_unique');
                });
            }
        }

        // ===== wa_customers =====
        if (Schema::hasTable('wa_customers')) {
            Schema::table('wa_customers', function (Blueprint $t) {
                if (!Schema::hasColumn('wa_customers', 'entity_id'))       $t->unsignedBigInteger('entity_id')->nullable()->after('id');
                if (!Schema::hasColumn('wa_customers', 'customer_jid'))    $t->string('customer_jid',191)->nullable()->after('entity_id');
                if (!Schema::hasColumn('wa_customers', 'customer_name'))   $t->string('customer_name',191)->nullable()->after('customer_jid');
            });

            if ($this->fkMissing('wa_customers', 'fk_wa_customers_entity_20250918')) {
                Schema::table('wa_customers', function (Blueprint $t) use ($ifrsEntities) {
                    $t->foreign('entity_id', 'fk_wa_customers_entity_20250918')
                      ->references('id')->on($ifrsEntities)->restrictOnDelete();
                });
            }

            if ($this->indexMissing('wa_customers', 'entity_customer_unique')) {
                Schema::table('wa_customers', function (Blueprint $t) {
                    $t->unique(['entity_id','customer_jid'], 'entity_customer_unique');
                });
            }
        }
    }

    public function down(): void
    {
        // لا نحذف بيانات — فقط نفك القيود والفهارس لو موجودة
        if (Schema::hasTable('wa_groups')) {
            Schema::table('wa_groups', function (Blueprint $t) {
                try { $t->dropForeign('fk_wa_groups_entity_20250918'); } catch (\Throwable $e) {}
                try { $t->dropUnique('entity_group_unique'); } catch (\Throwable $e) {}
            });
        }

        if (Schema::hasTable('wa_customers')) {
            Schema::table('wa_customers', function (Blueprint $t) {
                try { $t->dropForeign('fk_wa_customers_entity_20250918'); } catch (\Throwable $e) {}
                try { $t->dropUnique('entity_customer_unique'); } catch (\Throwable $e) {}
            });
        }
    }
};
