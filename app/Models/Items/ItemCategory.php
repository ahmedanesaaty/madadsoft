<?php

namespace App\Models\Items;
// use Stevebauman\Inventory\Traits\CategoryTrait;
// use Baum\Node;

/**
 * Class Category.
 */
use App\Models\BaseModel;
use App\Traits\EntityScopeTrait;
use App\Models\BaseEntityModel;

class ItemCategory extends BaseEntityModel
{
    // use CategoryTrait;
   use EntityScopeTrait;
    protected $table = 'item_categories';

    protected $fillable = [
        'name',
        'code'
    ];

    // protected $scoped = ['belongs_to'];

    /**
     * The hasMany inventories relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'category_id', 'id');
    }
    // public function parent()
    // {
    //     return $this->belongsTo(ItemCategory::class);
    // }
}
