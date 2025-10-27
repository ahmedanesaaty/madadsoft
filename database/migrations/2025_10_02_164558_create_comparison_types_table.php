<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // احذف الجدول إن وُجد (علشان نعيد إنشاءه من غير تدخل يدوي)
        Schema::dropIfExists('comparison_types');

        Schema::create('comparison_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();     // gt, lt, eq, between
            $table->string('label_ar', 50);           // التسمية بالعربية
            $table->string('label_en', 50)->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // أدخل القيم العربية الصحيحة مباشرة
        DB::table('comparison_types')->insert([
            ['code' => 'gt',      'label_ar' => 'أكبر من',  'label_en' => 'Greater Than', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'lt',      'label_ar' => 'أصغر من',  'label_en' => 'Less Than',    'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'eq',      'label_ar' => 'يساوي',    'label_en' => 'Equal',        'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'between', 'label_ar' => 'واقع بين', 'label_en' => 'Between',      'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('comparison_types');
    }
};
