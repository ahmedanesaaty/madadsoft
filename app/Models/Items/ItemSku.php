<?php

namespace App\Models\Items;

// use Stevebauman\Inventory\Traits\InventorySkuTrait;

/**
 * Class InventorySku.
 */
use App\Models\BaseModel;

class ItemSku extends BaseModel
{
    // use InventorySkuTrait;


    protected $fillable = [
        'item_id',
        'code',
    ];

    /**
     * The belongsTo item trait.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}
