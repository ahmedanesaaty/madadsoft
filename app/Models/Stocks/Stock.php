<?php

namespace App\Models\Stocks;

use Illuminate\Database\Eloquent\Model;
use Stevebauman\Inventory\Traits\InventoryStockTrait;

/**
 * Class InventoryStock.
 */
use App\Models\BaseEntityModel;
use App\Models\Items\Item;

class Stock extends BaseEntityModel
{
    // use InventoryStockTrait;

    protected $table = 'stocks';

    protected $fillable = [
        'id',
        'item_id',
        'entity_id',
        'location_id',
        'quantity',

    ];
    protected $appends = ['sku_code','name'];
    /**
     * The belongsTo inventory item relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function getNameAttribute()
    {
        return $this->item->name;
    }
    public function getSkuCodeAttribute()
    {
        return $this->item->sku_code;
    }


    // /**
    //  * The hasMany movements relationship.
    //  *
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function movements()
    // {
    //     return $this->hasMany(InventoryStockMovement::class, 'stock_id', 'id');
    // }

    /**
     * The hasMany transactions relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    // public function transactions()
    // {
    //     return $this->hasMany(StockTransaction::class, 'stock_id', 'id');
    // }

    /**
     * The hasOne location relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function location()
    {
        return $this->hasOne(Location::class, 'location_id', 'id');
    }

    public function put($qty)
    {
        if($this->isValidQuantity($qty) && $qty>0)
        {
            $this->quantity+=$qty;
            $this->save();
            return true;
        }
        return false;
    }
    public function take($qty)
    {
        $left = $this->quantity - $taking;
        if($this->isValidQuantity($left ))
        {
            $this->quantity = $left;
            $this->save();
            return true;
        }
        return false;
    }


}
