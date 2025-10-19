<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comparison_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();     // gt, lt, eq, between (تضيفها أنت يدويًا)
            $table->string('label_ar', 50);           // تسمية عربية
            $table->string('label_en', 50)->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comparison_types');
    }
};
