<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\CompanySegregatingTrait;
class CommissionGroup extends BaseModel
{
    use CompanySegregatingTrait;
    public static int $user_Type=1;
    protected $fillable = ['name','commission_type','commission_table','big_amount_percent'];

    protected $casts = [
        'commission_table' => 'array',
     
    ];
}
