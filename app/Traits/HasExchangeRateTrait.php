<?php

namespace App\Traits;
use App\Models\Accounts\Currency;
use App\Models\Accounts\ExchangeRate;
use Illuminate\Support\Facades\Auth;

trait HasExchangeRateTrait
{
    public static function bootHasExchangeRateTrait()
    {
       // static::addGlobalScope(new EntityScope);
        static::creating(
            function ($model) {
                if (!is_null($model->currency_id) && $model->currency_id !=
                Auth::user()->entity->currency_id) {
                 $exchangeRate=ExchangeRate::where('currency_id',$model->currency_id)->latest()->first();
                    $model->exchange_rate_id = $exchangeRate->id;
                }
            }
        );
        return null;
    }
}
