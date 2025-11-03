<?php

namespace App\Models;

use App\Traits\BranchAdminModelTrait;
use App\Traits\EntityScopeTrait;

class BranchUser extends User
{
     const USER_TYPE=0;
     use BranchAdminModelTrait;
     use EntityScopeTrait;
    // use AssignSuperAdminRoleTrait;

    public function entity()
    {
       // dd('user brANCH',$this);
        return $this->belongsTo(Branch::class);
    }
}
