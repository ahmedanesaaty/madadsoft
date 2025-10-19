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
        Schema::table('booking_user_tbl', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('payment_code');
            $table->string('phone')->after('payment_code')->nullable();
        });
    }

    public function down()
    {
        Schema::table('booking_user_tbl', function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'phone']);
        });
    }
};
