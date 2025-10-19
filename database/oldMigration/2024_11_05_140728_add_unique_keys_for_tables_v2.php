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
        
        Schema::table( config('ifrs.table_prefix').'entities', function (Blueprint $table) {
            $table->unique(['parent_id', 'name'],'entity_name_parent_unique');
        });
        Schema::table( 'countries', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'entity_name_company_unique');
        });

       
        Schema::table( 'cities', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'city_name_company_unique');
        });
        Schema::table( 'districts', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'district_name_company_unique');
        });
        Schema::table( 'purposes', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'purpose_name_company_unique');
        });
        Schema::table( 'sell_purposes', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'sell_purpose_name_company_unique');
        });
        
        Schema::table( 'identity_types', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'identity_type_name_company_unique');
        });
        Schema::table( 'targets', function (Blueprint $table) {
            $table->unique(['company_id', 'name'],'target_name_company_unique');
           // $table->unique('account_id','target_account_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::table( config('ifrs.table_prefix').'entities', function (Blueprint $table) {
            $table->dropUnique('entity_name_parent_unique');
        });
        Schema::table( 'countries', function (Blueprint $table) {
            $table->dropUnique('entity_name_company_unique');
        });

       
        Schema::table( 'cities', function (Blueprint $table) {
            $table->dropUnique('city_name_company_unique');
        });
        Schema::table( 'districts', function (Blueprint $table) {
            $table->dropUnique('district_name_company_unique');
        });
        Schema::table( 'purposes', function (Blueprint $table) {
            $table->dropUnique('purpose_name_company_unique');
        });
        Schema::table( 'sell_purposes', function (Blueprint $table) {
            $table->dropUnique('sell_purpose_name_company_unique');
        });
        Schema::table( 'sell_purposes', function (Blueprint $table) {
            $table->dropUnique('sell_purpose_name_company_unique');
        });
        Schema::table( 'identity_types', function (Blueprint $table) {
            $table->dropUnique('identity_type_name_company_unique');
        });
        Schema::table( 'targets', function (Blueprint $table) {
            $table->dropUnique('target_name_company_unique');
        });
    }
};
