<?php

namespace App\Models;
use App\Traits\EntityScopeTrait;
use App\Models\Stocks\Stock;
use App\Models\Accounts\Account;
// use Baum\Node;

/**
 * Class Location.
 */
use Illuminate\Database\Eloquent\Relations\HasOne;

class Location extends BaseEntityModel
{
   
    protected $table = 'stock_locations';

    protected $fillable = [
        'name',
        'account_id',
        'entity_id',
        "discription"
    ];

    //protected $scoped = ['belongs_to'];

    /**
     * The hasMany stocks relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function stocks()
    {
        return $this->hasMany(Stock::class, 'location_id', 'id');
    }
    public function account(): HasOne{
        return $this->hasOne(Account::class);
    }
}
