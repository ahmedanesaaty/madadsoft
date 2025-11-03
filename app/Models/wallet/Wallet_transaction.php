<?php

namespace App\Models\wallet;


use App\Traits\EntityScopeTrait;
use Bavix\Wallet\Internal\Observers\TransactionObserver;
use Bavix\Wallet\Models\Transaction;
// use IFRS\Models\Entity as ModelsEntity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Accounts\Entity;
class Wallet_transaction extends Model
{

    use HasFactory;
    // EntityScopeTrait;
    protected $table = 'wallet_transaction';
    protected $fillable = [
        'payable_type',
        'payable_id',
        'wallet_id',
        'uuid',
        'type',
        'amount',
        'confirmed',
        'meta',
        'entity_id'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'confirmed' => 'boolean',
        // 'meta' => 'json'
        'meta' => 'array'
    ];
//   protected $casts = [
//         'meta' => 'json',
//     ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            $transaction->uuid = (string) Str::uuid();
            $transaction->entity_id = auth()->user()->entity_id;
        });
    }

    public function payable()
    {
        return $this->morphTo();
    }

    public function wallet()
    {
        return $this->belongsTo(\App\Models\wallet\Customer_mlti_wallet::class);
    }

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }
}
