<?php

namespace App\Models\Accounts;

use App\Models\CurrencyExchangeRate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use IFRS\Models\Currency as IfCurrency;
use App\Traits\CompanySegregatingTrait;
use App\Traits\EntityScopeTrait;
use App\Traits\Owner\OwnerIdTrait;

class Currency extends IfCurrency
{
    // use EntityScopeTrait;

    protected $fillable = [
        'name',
        'currency_code',
        'entity_id',
        'company_id',
    ];

    // use CompanySegregatingTrait;
    // use OwnerIdTrait;

    public function currencyExchangeRates()
    {
        return $this->hasMany(CurrencyExchangeRate::class);
    }


    public function latestExchangeRate()
    {
        return $this->hasOne(ExchangeRate::class)->latest();
    }

    public function exchangeRates()
    {
        return $this->hasMany(ExchangeRate::class);
    }
    public function formatAmount($amount)
    {
        // Implement your currency formatting logic here
        // For example:
        return number_format($amount, $this->decimals, $this->decimal_separator, $this->thousands_separator);
    }

}
