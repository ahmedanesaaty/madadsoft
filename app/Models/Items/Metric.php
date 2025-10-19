<?php

namespace App\Models\Items;
/**
 * Class Metric.
 */
use App\Traits\HasUserId;
use App\Models\BaseModel;
use App\Traits\EntityScopeTrait;
use App\Models\BaseEntityModel;

class Metric extends BaseEntityModel
{
    use HasUserId;
    // use EntityScopeTrait;
    // protected $table = 'metrics';

    /**
     * The hasMany inventory items relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    protected $fillable = [
        'name','symbol'
    ];
    public function items()
    {
        return $this->hasMany(Item::class, 'metric_id', 'id');
    }
}
