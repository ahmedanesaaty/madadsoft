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
        Schema::table('customer_wallet', function (Blueprint $table) {
            $table->string('avatar')->nullable();
            $table->string('identical_image_back')->nullable(); //الصوره الخلفيه للعميل
            $table->string('identical_with_selfy')->nullable(); //صورد الهويه مع السلفي

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_wallet');
    }
};
