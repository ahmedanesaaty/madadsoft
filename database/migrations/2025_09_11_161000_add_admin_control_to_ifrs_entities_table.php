<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ifrs_entities', function (Blueprint $table) {
            if (! Schema::hasColumn('ifrs_entities', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('locale');
            }
            if (! Schema::hasColumn('ifrs_entities', 'blocked_until')) {
                $table->dateTime('blocked_until')->nullable()->after('is_active');
            }
            if (! Schema::hasColumn('ifrs_entities', 'blocked_reason')) {
                $table->string('blocked_reason')->nullable()->after('blocked_until');
            }
            if (! Schema::hasColumn('ifrs_entities', 'license_status')) {
                $table->enum('license_status', ['active','inactive'])->default('active')->after('blocked_reason');
            }
            if (! Schema::hasColumn('ifrs_entities', 'license_expires_at')) {
                $table->dateTime('license_expires_at')->nullable()->after('license_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ifrs_entities', function (Blueprint $table) {
            if (Schema::hasColumn('ifrs_entities', 'license_expires_at')) {
                $table->dropColumn('license_expires_at');
            }
            if (Schema::hasColumn('ifrs_entities', 'license_status')) {
                $table->dropColumn('license_status');
            }
            if (Schema::hasColumn('ifrs_entities', 'blocked_reason')) {
                $table->dropColumn('blocked_reason');
            }
            if (Schema::hasColumn('ifrs_entities', 'blocked_until')) {
                $table->dropColumn('blocked_until');
            }
            if (Schema::hasColumn('ifrs_entities', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};




