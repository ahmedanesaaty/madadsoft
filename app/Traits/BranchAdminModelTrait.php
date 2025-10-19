<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use App\Models\Branch;

trait BranchAdminModelTrait
{
    //
    public function __construct($attributes = [])
    {
        // dd("222xxxxxxxxxxxxxx");
        $attributes['user_type'] = self::USER_TYPE;

        parent::__construct($attributes);
    }
    public static function bootBranchAdminModelTrait()
    {
        //  dd("333xxxxxxxxxxxxxx",self::USER_TYPE);
        static::addGlobalScope('UserType', function (Builder $builder) {
            $builder->where('user_type', self::USER_TYPE);
        });
    }

    public function getMorphClass()
    {
        return User::class;
    }
    // public function entity()
    // {
    //     return $this->belongsTo(Branch::class);
    // }
}
