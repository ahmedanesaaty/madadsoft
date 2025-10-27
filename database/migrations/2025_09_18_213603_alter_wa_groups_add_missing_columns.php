<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (! Schema::hasTable('wa_groups')) return;

        Schema::table('wa_groups', function (Blueprint $table) {
            if (! Schema::hasColumn('wa_groups', 'session_name')) {
                $table->string('session_name', 191)->nullable();
            }
            if (! Schema::hasColumn('wa_groups', 'display_name')) {
                $table->string('display_name', 191)->nullable();
            }
            if (! Schema::hasColumn('wa_groups', 'account_name')) {
                if (Schema::hasColumn('wa_groups', 'group_name')) {
                    $table->string('account_name', 191)->nullable()->after('group_name');
                } else {
                    $table->string('account_name', 191)->nullable();
                }
            }

            if (! Schema::hasColumn('wa_groups', 'country_dial')) {
                $anchor = Schema::hasColumn('wa_groups', 'account_name') ? 'account_name' : 'group_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
                    $table->string('country_dial', 8)->nullable()->after($anchor);
                } else {
                    $table->string('country_dial', 8)->nullable();
                }
            }

            if (! Schema::hasColumn('wa_groups', 'account_msisdn')) {
                $anchor = Schema::hasColumn('wa_groups', 'country_dial') ? 'country_dial' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
                    $table->string('account_msisdn', 32)->nullable()->after($anchor);
                } else {
                    $table->string('account_msisdn', 32)->nullable();
                }
            }

            if (! Schema::hasColumn('wa_groups', 'transfer_type')) {
                $anchor = Schema::hasColumn('wa_groups', 'account_msisdn') ? 'account_msisdn' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
                    $table->unsignedTinyInteger('transfer_type')->nullable()->after($anchor);
                } else {
                    $table->unsignedTinyInteger('transfer_type')->nullable();
                }
            }

            if (! Schema::hasColumn('wa_groups', 'currency')) {
                $anchor = Schema::hasColumn('wa_groups', 'transfer_type') ? 'transfer_type' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
                    $table->string('currency', 12)->nullable()->after($anchor);
                } else {
                    $table->string('currency', 12)->nullable();
                }
            }

            if (! Schema::hasColumn('wa_groups', 'entity_name')) {
                $anchor = Schema::hasColumn('wa_groups', 'currency') ? 'currency' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
                    $table->string('entity_name', 191)->nullable()->after($anchor);
                } else {
                    $table->string('entity_name', 191)->nullable();
                }
            }

            if (! Schema::hasColumn('wa_groups', 'allow_in_group')) {
                $anchor = Schema::hasColumn('wa_groups', 'entity_name') ? 'entity_name' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
                    $table->boolean('allow_in_group')->default(false)->after($anchor);
                } else {
                    $table->boolean('allow_in_group')->default(false);
                }
            }

            if (! Schema::hasColumn('wa_groups', 'active')) {
                $anchor = Schema::hasColumn('wa_groups', 'allow_in_group') ? 'allow_in_group' : 'account_name';
                if ($anchor && Schema::hasColumn('wa_groups', $anchor)) {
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


