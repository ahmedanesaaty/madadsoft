<?php

namespace App\Models\Items;


// use Stevebauman\Inventory\Traits\AssemblyTrait;
// use Stevebauman\Inventory\Traits\InventoryVariantTrait;
// use App\Traits\Inventory\InventoryTrait;

/**
 * Class Inventory.
 */
use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\HasUserId;
use App\Traits\Stocks\ItemSkuTrait;
use App\Traits\Stocks\ItemStockTrait;

use App\Traits\EntityScopeTrait;

use App\Models\BaseEntityModel;

class Item extends BaseEntityModel implements HasMedia
{
    use InteractsWithMedia;
    use ItemSkuTrait;
    use ItemStockTrait;
    // use EntityScopeTrait;
   // use InventoryTrait;
    // use InventoryVariantTrait;
    // use AssemblyTrait;
    use HasUserId;

    // protected $table = 'items';

    protected $fillable = [
        'user_id',
        'category_id',
        'metric_id',
        'name',
        'description',
        'price',
        'cost',
        'tax_id'

    ];
    protected $appends = ['sku_code'];
    /**
     * The hasOne category relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function category()
    {
        return $this->hasOne(ItemCategory::class,'id', 'category_id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }

    /**
     * The hasOne metric relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function metric()
    {
        return $this->belongsTo(Metric::class);
    }

    

    /**
     * The hasMany stocks relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
   


  
}
