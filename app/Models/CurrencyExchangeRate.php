<?php

namespace App\Models;

use App\Models\Accounts\Currency;
use App\Models\Accounts\Entity;
use Illuminate\Database\Eloquent\Model;
use IFRS\Traits\Segregating;
use IFRS\Interfaces\Segregatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Traits\CompanySegregatingTrait;
use App\Traits\SetModelEntityTrait;
class CurrencyExchangeRate extends BaseModel // implements Segregatable
{
    public static int $user_Type=1;
    use SetModelEntityTrait;
    use CompanySegregatingTrait;

    protected $fillable = ['buying','selling','currency_id','entity_id','to_currency_id'];

    public function entity(): BelongsTo{
        return $this->belongsTo(Entity::class);
    }
    public function currency(): BelongsTo{
        return $this->belongsTo(Currency::class);
    }


    public function to_currency()
{
    return $this->hasOne(Currency::class, 'id', 'to_currency_id');
}
}
