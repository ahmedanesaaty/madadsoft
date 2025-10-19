<?php

namespace App\Traits\Stocks;
use App\Models\Stocks\Stock;
trait ItemStockTrait
{
    //
    public function stocks()
    {
        return $this->hasMany(Stock::class, 'item_id', 'id');
    }
    public  function getStockFromLocation($location)
    {
        
        $stock = $this->stocks()
            ->where('item_id', $this->getKey())
            ->where('location_id',$location)
            ->first();
        if ($stock) {
            return $stock;
        } else {

            return $this->stocks()->create([
                'item_id'=>$this->getKey(),
                'location_id'=>$location
            ]);
           
           
        }
    }
}
