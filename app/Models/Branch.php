<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use App\Models\Scopes\BranchEntityScope;
use App\Traits\CompanySegregatingTrait;
// use App\Traits\BranchSettingTrait;
use App\Models\Accounts\Entity;

use App\Traits\HasCommissionTrait;
class Branch extends Entity
{
    use CompanySegregatingTrait;
    use HasCommissionTrait;
   

    public function getMorphClass()
    {
        return Entity::class;
    }
    public function __construct($attributes = [])
    {
        $attributes['parent_id'] = Auth::user()->entity_id??null;
        $attributes['locale'] ="ar_BH";
        
        parent::__construct($attributes);
    }

    public function parent()
    {
        return $this->belongsTo(Company::class);
    }

    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new BranchEntityScope);
      
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

}
