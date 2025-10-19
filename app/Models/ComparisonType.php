<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComparisonType extends Model
{
    protected $table = 'comparison_types';

    protected $fillable = [
        'code',       // مثال: gt, lt, eq, between
        'label_ar',   // عربي: أكبر من / أصغر من / يساوي / واقع بين
        'label_en',
        'sort_order',
    ];

    public function targats(): HasMany
    {
        return $this->hasMany(\App\Models\TblTargat::class, 'comparison_type_id');
    }
}
