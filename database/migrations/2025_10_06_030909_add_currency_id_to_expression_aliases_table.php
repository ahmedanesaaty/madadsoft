<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expression_aliases', function (Blueprint $table) {
            // أضف العمود فقط إذا غير موجود
            if (! Schema::hasColumn('expression_aliases', 'currency_id')) {
                $table->foreignId('currency_id')
                    ->nullable()
                    ->after('alias')
                    ->constrained('currencies')
                    ->cascadeOnUpdate()
                    ->nullOnDelete(); // إذا انحذفت العملة نخليها NULL
            }
        });
    }

    public function down(): void
    {
        Schema::table('expression_aliases', function (Blueprint $table) {
            if (Schema::hasColumn('expression_aliases', 'currency_id')) {
                // إسقاط الـ FK ثم العمود (تبعاً لإصدارك)
                // الطريقة الحديثة:
                if (method_exists($table, 'dropConstrainedForeignId')) {
                    $table->dropConstrainedForeignId('currency_id');
                } else {
                    // fallback للأقدم
                    $table->dropForeign('expression_aliases_currency_id_foreign');
                    $table->dropColumn('currency_id');
                }
            }
        });
    }
};
