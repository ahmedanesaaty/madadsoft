<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ifrs_entities', function (Blueprint $table) {
            // عمود شعار الشركة، نص قصير، قابل أن يكون فارغ
            $table->string('logo', 255)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('ifrs_entities', function (Blueprint $table) {
            $table->dropColumn('logo');
        });
    }
};
