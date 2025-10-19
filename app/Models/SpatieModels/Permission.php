<?php

namespace App\Models\SpatieModels;


use Spatie\Permission\Models\Permission as SpatiePermission;
use App\Models\Accounts\Entity;
class Permission extends SpatiePermission
{
    public function team()
    {
        return $this->belongsTo(Entity::class);
    }
   
}
