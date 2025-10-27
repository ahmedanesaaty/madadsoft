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
        Schema::create('providers', function (Blueprint $table) {
            $table->id();

            // اسم المزود
            $table->string('name');

            // دومين المزود - فريد (Unique)
            $table->string('domain')->unique();

            // حالة التفعيل 0/1 (في SQL Server = BIT)
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // فهرس للبحث السريع بالاسم (اختياري)
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
