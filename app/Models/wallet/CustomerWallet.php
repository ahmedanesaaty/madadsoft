<?php

namespace App\Models\wallet;

use App\Models\Accounts\Account;
use App\Models\Accounts\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use IFRS\Traits\IFRSUser;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles; // ← أضِف هذا


class CustomerWallet extends Authenticatable implements JWTSubject
{
    use HasApiTokens, Notifiable, HasFactory, IFRSUser;
    // DisableEntityScopeTrait;


        use HasApiTokens, Notifiable, HasFactory, IFRSUser, HasRoles; // ← أضِف HasRoles هنا

        protected $guard_name = 'api'; // ← أضِف هذا

    protected $table = 'customer_wallet';
    // protected $guerded=[''];
    protected $fillable = [
        'name',
        'mobile',
        'password',
        'address',
        'active',
        'entity_id',
        'account_id',
        'discription',
        'nationality',
        'gender',
        'identical_no',
        'identical_image',
        'identical_date',
        'photo_skip',
        'avatar',
        'identical_image_back',
        'identical_with_selfy',
        'user_area'
    ];

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }



    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->entity_id=  1;
      
        });
    }

    protected $hidden  =
    [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'photo_skip' => 'boolean',
        ];
    }
    public function getJWTIdentifier()
    {
        return $this->getKey(); // Typically the primary key
    }

    public function getJWTCustomClaims()
    {
        return []; // Add custom claims here if needed
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(Customer_mlti_wallet::class, 'user_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
