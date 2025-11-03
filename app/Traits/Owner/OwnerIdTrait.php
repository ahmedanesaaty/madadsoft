<?php

namespace App\Traits\Owner;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

trait OwnerIdTrait
{
    //

    public static function bootOwnerIdTrait()
    {
  
        static::creating(
            function ($model) {    
                if (Auth::check() && is_null($model->owner_id)) {
                    $model->owner_id =Auth::user()->id;                    
                } 

            }
        );
        return null;
    }


    public function owner()
    {
        return $this->BelongsTo(User::class, 'owner_id');
    }
}
