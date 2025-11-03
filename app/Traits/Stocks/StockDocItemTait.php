<?php

namespace App\Traits\Stocks;

trait StockDocItemTait
{
    //
    public static function bootStockDocItemTait()
    {
        
        static::created(function (Model $record) {
            $record->generateSku();
        });

        /*
         * Generate an SKU if the item has been assigned a category,
         * this will not overwrite any SKU the item had previously
         */
        // static::updated(function (Model $record) {
        //     if ($record->category_id !== null) {
        //         $record->generateSku();
        //     }
        // });
    }
}
