<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (!Schema::hasColumn('tbltargat', 'comparison_type_id')) {
                $table->foreignId('comparison_type_id')
                    ->nullable()
                    ->constrained('comparison_types')
                    ->nullOnDelete()
                    ->after('operation_type');
            }

            if (!Schema::hasColumn('tbltargat', 'amount')) {
                $table->decimal('amount', 18, 3)->nullable()->after('comparison_type_id'); // يستخدم للمفرد + كـ(من) في "بين"
            }

            if (!Schema::hasColumn('tbltargat', 'amount_max')) {
                $table->decimal('amount_max', 18, 3)->nullable()->after('amount'); // يستخدم كـ(إلى) فقط عند "بين"
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbltargat', function (Blueprint $table) {
            if (Schema::hasColumn('tbltargat', 'comparison_type_id')) {
                $table->dropConstrainedForeignId('comparison_type_id');
            }
            if (Schema::hasColumn('tbltargat', 'amount_max')) {
                $table->dropColumn('amount_max');
            }
            // غالبًا نُبقي amount موجودًا، احذفه لو أردت:
            // if (Schema::hasColumn('tbltargat', 'amount')) $table->dropColumn('amount');
        });
    }
};
