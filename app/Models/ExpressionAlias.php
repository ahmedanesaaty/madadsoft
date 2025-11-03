<?php

namespace App\Models;

use App\Models\BaseEntityModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpressionAlias extends BaseEntityModel
{
    protected $table = 'expression_aliases';

    protected $fillable = [
        'entity_id',
        'kind',        // ثابت: currency
        'original',    // الاسم الأصلي (تكتب نص)
        'alias',       // الاسم البديل (سيتعبأ تلقائياً من العملة)
        'currency_id', // FK لجدول العملات
        'active',
        'priority',
    ];

    protected $casts = [
        'active'   => 'boolean',
        'priority' => 'integer',
    ];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }
}
