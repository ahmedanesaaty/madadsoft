<?php

namespace App\Models\Accounts;

use App\Traits\EntityScopeTrait;
use IFRS\Models\ExchangeRate as IfExchangeRate;

class ExchangeRate extends IfExchangeRate
{
    public static int $user_Type = 2;
    use EntityScopeTrait;
    protected $fillable = [
        'valid_from',
        'valid_to',
        'currency_id',
        'rate',
        'entity_id',
        'company_id',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
