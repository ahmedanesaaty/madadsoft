<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use IFRS\Models\Transaction;
use App\Traits\HasUserId;
use App\Traits\EntityScopeTrait;
use App\Traits\SetModelEntityTrait;
use Illuminate\Support\Facades\Auth;
use App\Traits\Owner\ShowOtherUserRecordsTrait;
class OutTransfer extends BaseModel
{

    use HasUserId;
    use EntityScopeTrait;
    use SetModelEntityTrait;
    use ShowOtherUserRecordsTrait;
    protected $table="out_transfers";
    protected $fillable = ['amount','currency_id','transaction_id','entity_id','account_id',
                            'payment_type','payment_date',
                            'com','com_currency_id',
                            'user_id','in_transfer_id',
                            'note'
                        ];


    public function account(): BelongsTo{
        return $this->belongsTo(Account::class);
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
    public function InTransfer(): BelongsTo{
        return $this->belongsTo(InTransfer::class)->withoutGlobalScope("App\Models\Scopes\EntityScope");
    }

public function com_currency()
{
    return $this->hasOne(Currency::class, 'id', 'com_currency_id');
}


// public static function boot(): void
// {
//     parent::boot();
//     static::creating(
//         function ($model) {
//             if (Auth::check() && is_null($model->entity_id)) {
//                 $model->entity_id = Auth::user()->entity->id;

//             }
//          //   dd($model);

//         }
//     );

// }

}
