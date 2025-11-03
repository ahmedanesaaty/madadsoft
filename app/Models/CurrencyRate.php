<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrencyRate extends Model
{
    // لو عامل جدولك باسم tblcurrency_rates
    protected $table = 'tblcurrency_rates';

    protected $fillable = ['entity_id', 'currency_id', 'rate'];

    protected $casts = [
        'entity_id'   => 'integer',
        'currency_id' => 'integer',
        'rate'        => 'decimal:6',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }
}
