<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Accounts\Entity;
use IFRS\Models\transaction;
use App\Traits\EntityScopeTrait;
use App\Traits\SetModelEntityTrait;

use App\Traits\HasUserId;

use App\Traits\Owner\ShowOtherUserRecordsTrait;

class SellBuyCurrency extends BaseModel 
{
    use EntityScopeTrait;
    use SetModelEntityTrait;
    use HasUserId;
    use ShowOtherUserRecordsTrait;
    protected $table='sell_buy_currencies';

    protected $fillable = ['amount','currency_id','transaction_id','entity_id','account_id',
    'customer_name','customer_mobile',
    'identity_type_id','identity_id',
    'operation_type','operation_date',
    'cost_amount','cost_currency_id','exchange_rate',
    'sell_purpose_id','user_id',
    'note','money_resource',
    // 'target_id','doc_id','ref_doc_id',

];



public function entity(): BelongsTo{
return $this->belongsTo(Entity::class);
}
public function account(): BelongsTo{
return $this->belongsTo(Account::class);
}

public function identity_type(): BelongsTo{
return $this->belongsTo(IdentityType::class);
}

public function sell_purpose(): BelongsTo{
return $this->belongsTo(SellPurpose::class);
}
public function user(): BelongsTo{
return $this->belongsTo(User::class);
}
public function transaction(): BelongsTo{
return $this->belongsTo(Transaction::class);
}
public function currency(): BelongsTo{
return $this->belongsTo(Currency::class);
}


public function cost_currency()
{
    return $this->hasOne(Currency::class, 'id', 'cost_currency_id');
}

}
