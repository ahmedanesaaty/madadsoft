<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ntrips', function (Blueprint $table) {
            if (! Schema::hasColumn('ntrips', 'capacity')) {
                $table->integer('capacity')->default(0)->after('price');
            }
            if (! Schema::hasColumn('ntrips', 'booked_seats')) {
                $table->integer('booked_seats')->default(0)->after('capacity');
            }
            if (! Schema::hasColumn('ntrips', 'status')) {
                $table->enum('status', ['active','full','inactive'])->default('active')->after('booked_seats');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ntrips', function (Blueprint $table) {
            if (Schema::hasColumn('ntrips', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('ntrips', 'booked_seats')) {
                $table->dropColumn('booked_seats');
            }
            if (Schema::hasColumn('ntrips', 'capacity')) {
                $table->dropColumn('capacity');
            }
        });
    }
};


