<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use IFRS\Traits\Segregating;
use IFRS\Interfaces\Segregatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasCommissionTrait;
use App\Traits\CompanySegregatingTrait;

class Target extends BaseModel // implements Segregatable
{
    public static int $user_Type=2;
    use CompanySegregatingTrait;
    use HasCommissionTrait;


    protected $fillable = ['name','mobile','address','active','account_id','district_id','discription'];
    
    // public function entity(): BelongsTo{
    //     return $this->belongsTo(Entity::class);
    // }
    public function account(): BelongsTo{
        return $this->belongsTo(Account::class);
    }

    public function district(): BelongsTo{
        return $this->belongsTo(District::class);
    }
    // public function commission()
    // {
    //     return $this->morphOne(Commission::class, 'comsionable');
    // }
}
