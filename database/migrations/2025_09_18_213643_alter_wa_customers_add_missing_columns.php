<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (! Schema::hasTable('wa_customers')) return;

        Schema::table('wa_customers', function (Blueprint $table) {
            if (! Schema::hasColumn('wa_customers', 'session_name')) {
                $table->string('session_name', 191)->nullable();
            }
            if (! Schema::hasColumn('wa_customers', 'customer_number')) {
                $anchor = Schema::hasColumn('wa_customers', 'customer_name') ? 'customer_name' : null;
                if ($anchor) $table->string('customer_number', 64)->nullable()->after($anchor);
                else $table->string('customer_number', 64)->nullable();
            }
            if (! Schema::hasColumn('wa_customers', 'account_name')) {
                $anchor = Schema::hasColumn('wa_customers', 'customer_number') ? 'customer_number' : 'customer_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->string('account_name', 191)->nullable()->after($anchor);
                } else {
                    $table->string('account_name', 191)->nullable();
                }
            }
            if (! Schema::hasColumn('wa_customers', 'transfer_type')) {
                $anchor = Schema::hasColumn('wa_customers', 'account_name') ? 'account_name' : 'customer_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->unsignedTinyInteger('transfer_type')->nullable()->after($anchor);
                } else {
                    $table->unsignedTinyInteger('transfer_type')->nullable();
                }
            }
            if (! Schema::hasColumn('wa_customers', 'currency')) {
                $anchor = Schema::hasColumn('wa_customers', 'transfer_type') ? 'transfer_type' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->string('currency', 12)->nullable()->after($anchor);
                } else {
                    $table->string('currency', 12)->nullable();
                }
            }
            if (! Schema::hasColumn('wa_customers', 'entity_name')) {
                $anchor = Schema::hasColumn('wa_customers', 'currency') ? 'currency' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->string('entity_name', 191)->nullable()->after($anchor);
                } else {
                    $table->string('entity_name', 191)->nullable();
                }
            }
            if (! Schema::hasColumn('wa_customers', 'allow_in_group')) {
                $anchor = Schema::hasColumn('wa_customers', 'entity_name') ? 'entity_name' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->boolean('allow_in_group')->default(false)->after($anchor);
                } else {
                    $table->boolean('allow_in_group')->default(false);
                }
            }
            if (! Schema::hasColumn('wa_customers', 'allow_in_private')) {
                $anchor = Schema::hasColumn('wa_customers', 'allow_in_group') ? 'allow_in_group' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->boolean('allow_in_private')->default(false)->after($anchor);
                } else {
                    $table->boolean('allow_in_private')->default(false);
                }
            }
            if (! Schema::hasColumn('wa_customers', 'active')) {
                $anchor = Schema::hasColumn('wa_customers', 'allow_in_private') ? 'allow_in_private' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_customers', $anchor)) {
                    $table->boolean('active')->default(true)->after($anchor);
                } else {
                    $table->boolean('active')->default(true);
                }
            }
        });
    }

    public function down(): void {
        // Ù„Ø§ Ø¥Ø³Ù‚Ø§Ø·
    }
};


