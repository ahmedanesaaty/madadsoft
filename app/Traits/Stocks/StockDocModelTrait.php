<?php

namespace App\Traits\Stocks;
use Illuminate\Database\Eloquent\Builder;

trait StockDocModelTrait
{
    //
    public function __construct($attributes = [])
    {
       $attributes['transaction_type'] = self::PREFIX;;
       $attributes['operation_type'] =  self::OperationType();
      // dd($attributes);
       // parent::__construct($attributes);
    }
    public static function bootStockDocModelTrait(): void
    {
       
        static::addGlobalScope('StockDocType', function (Builder $builder) {
            $builder->where('transaction_type', self::PREFIX);
        });
    }

    public static function OperationType()
    {
       return config('plus.StockDocsType')[self::PREFIX];
    }
    
}
