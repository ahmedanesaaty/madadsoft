<?php

namespace App\Models\wallet;

use App\Models\Accounts\Currency;
use App\Models\Accounts\Entity;
use App\Models\BaseEntityModel;
use App\Models\wallet\CustomerWallet;
use App\Traits\DisableEntityScopeTrait;
use App\Traits\EntityScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Customer_mlti_wallet extends Model
{
    // use EntityScopeTrait;

    use HasFactory;
    // EntityScopeTrait;
    protected $table = 'customer_multi_wallet';
    protected $fillable = [
        'user_id',
        'currency_id',
        'balance',
        'wallet_id',
        'entity_id'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($wallet) {
               $wallet->entity_id = auth()->user()->entity_id;
            if (!$wallet->wallet_id) {
                $wallet->wallet_id = 'WAL-' . Str::random(10);

            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(CustomerWallet::class, 'user_id');
    }

    public function currency(): BelongsTo
    {
    //     return $this->belongsTo(Currency::class);
    // }
        return $this->belongsTo(Currency::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Wallet_transaction::class, 'wallet_id');
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Deposit amount must be positive');
        }

        $this->balance += $amount;
        $this->save();

        // Record transaction
        $this->transactions()->create([
            'payable_type' => self::class,
            'payable_id' => $this->user_id,
            'type' => 'deposit',
            'amount' => $amount,
            'confirmed' => true,
            'meta' => [
                'currency' => $this->currency->currency_code,
                'previous_balance' =>(double) $this->balance - $amount,
                'current_balance' =>(double) $this->balance
            ]
        ]);
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Withdrawal amount must be positive');
        }

        if ($this->balance < $amount) {
            throw new \InvalidArgumentException('Insufficient funds');
        }

        $previousBalance = $this->balance;
        $this->balance -= $amount;
        $this->save();
        // Record transaction
        $this->transactions()->create([
            'payable_type' => self::class,
            'payable_id' => $this->user_id,
            'type' => 'withdraw',
            'amount' => $amount,
            'confirmed' => true,
            'meta' => [
                'currency' => $this->currency->currency_code,
                'previous_balance' =>(double) $previousBalance,
                'current_balance' =>(double) $this->balance
            ]
        ]);
    }

    // public function getFormattedBalanceAttribute(): string
    // {
    //     if ($this->currency) {
    //         return $this->currency->formatAmount($this->balance);
    //     }

    //     return number_format($this->balance, 2); // fallback format
    // }

    public function getFormattedBalanceAttribute(): string
    {
        // dd($this->currency());
        return $this->currency->formatAmount($this->balance);
    }

    //  public function formatAmount($amount)
    // {
    //     // Implement your currency formatting logic here
    //     // For example:
    //     return number_format($amount, $this->decimals, $this->decimal_separator, $this->thousands_separator);
    // }
    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }
}

