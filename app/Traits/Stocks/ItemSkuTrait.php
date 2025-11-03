<?php

namespace App\Traits\Stocks;
use Illuminate\Database\Eloquent\Model;
use App\Models\Items\ItemSku;

trait ItemSkuTrait
{
    //
    
    use DatabaseTransactionTrait;
    public static function bootItemSkuTrait()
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
    public function generateSku()
    {
        if ($this->hasSku()) {
            return $this->sku;
        }
        $prefix=trim($this->category->code);
        $code = str_pad($this->getKey(), 4, '0', STR_PAD_LEFT);
         return $this->processSkuGeneration($this->getKey(), $prefix.$code);
     }
     public function hasSku()
     {
         if ($this->sku) {
             return true;
         }
 
         return false;
     }

     public function sku()
     {
         return $this->hasOne(ItemSku::class, 'item_id', 'id');
     }
    private function processSkuGeneration($inventoryId, $code)
    {
        $this->dbStartTransaction();

        try {
            $insert = [
                'item_id' => $inventoryId,
                'code' => $code,
            ];

            $record = $this->sku()->create($insert);

            if ($record) {
                $this->dbCommitTransaction();
                return $record;
            }
        } catch (\Exception $e) {
            $this->dbRollbackTransaction();
        }

        return false;
    }
    public function getSku()
    {
        if ($this->hasSku()) {
            return $this->sku->code;
        }

        return;
    }

    /**
     * Laravel accessor for the current items SKU.
     *
     * @return null|string
     */
    public function getSkuCodeAttribute()
    {
        return $this->getSku();
    }


}
