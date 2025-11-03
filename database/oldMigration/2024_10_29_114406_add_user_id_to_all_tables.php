<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(config('ifrs.table_prefix').'accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table(config('ifrs.table_prefix').'categories', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table(config('ifrs.table_prefix').'entities', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table(config('ifrs.table_prefix').'reporting_periods', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table(config('ifrs.table_prefix').'currencies', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table('sell_purposes', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table('targets', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
		Schema::table('countries', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
		Schema::table('districts', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');  
		});
		Schema::table('cities', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
		Schema::table('purposes', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        }); 
        Schema::table('commission_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table( config('ifrs.table_prefix').'exchange_rates', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
        });
        Schema::table('identity_types', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
        Schema::table('in_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
        Schema::table('out_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
        Schema::table('sell_buy_currencies', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
        Schema::table(config('ifrs.table_prefix').'transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
        Schema::table('currency_exchange_rates', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users');
           });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(config('ifrs.table_prefix').'accounts', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table(config('ifrs.table_prefix').'categories', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table(config('ifrs.table_prefix').'entities', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
       
        Schema::table(config('ifrs.table_prefix').'reporting_periods', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });

        Schema::table(config('ifrs.table_prefix').'currencies', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });

        Schema::table('sell_purposes', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('targets', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
		 Schema::table('countries', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
		 Schema::table('districts', function (Blueprint $table) {
            $table->dropColumn('owner_id');
		});
		 Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
		 Schema::table('purposes', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        }); 
        Schema::table('commission_groups', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });

        Schema::table( config('ifrs.table_prefix').'exchange_rates', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('identity_types', function (Blueprint $table) {
            $table->dropColumn('owner_id');
           });

        Schema::table('in_transfers', function (Blueprint $table) {
            $table->dropColumn('owner_id');
           });
        Schema::table('out_transfers', function (Blueprint $table) {
            $table->dropColumn('owner_id');
           });
        Schema::table('sell_buy_currencies', function (Blueprint $table) {
            $table->dropColumn('owner_id');
           });
        Schema::table(config('ifrs.table_prefix').'transactions', function (Blueprint $table) {
            $table->dropColumn('owner_id');
           });

        Schema::table('customers', function (Blueprint $table) {
             $table->dropColumn('owner_id');
           });
        Schema::table('currency_exchange_rates', function (Blueprint $table) {
             $table->dropColumn('owner_id');
           });
    }
};
