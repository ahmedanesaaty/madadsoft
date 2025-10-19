<?php

namespace App\Traits;

trait UserCompanyTrait
{
    //

    public function getCompanyIdAttribute()
    {
        
       if ($this->entity?->parent_id)
        return $this->entity->id;
        return $this->entity->parent->id;
        return 0;
    }
}
