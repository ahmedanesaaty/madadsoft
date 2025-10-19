<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('comparison_types')->upsert([
            ['code' => 'gt',      'label_ar' => 'أكبر من',  'label_en' => 'Greater Than', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'lt',      'label_ar' => 'أصغر من',  'label_en' => 'Less Than',    'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'eq',      'label_ar' => 'يساوي',    'label_en' => 'Equal',        'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'between', 'label_ar' => 'واقع بين', 'label_en' => 'Between',      'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['label_ar','label_en','sort_order','updated_at']);
    }

    public function down(): void
    {
        DB::table('comparison_types')
            ->whereIn('code', ['gt','lt','eq','between'])
            ->delete();
    }
};
