<?php

namespace App\Traits\Stocks;

trait InvoiceModelSettingTrait
{
    //
    public function __construct($attributes = [])
    {
         $attributes['invoice_type'] = self::INVOICE_TYPE;
    }

    public static function boot(): void
    {
        static::addGlobalScope('InvoiceType', function (Builder $builder) {
            $builder->where('invoice_type', self::INVOICE_TYPE);
        });
    }
}
