<?php

namespace App\Traits;
use Illuminate\Support\Facades\Auth;

trait ModelHasEntityIdTrait
{
    //
    public static function bootModelHasEntityIdTrait()
    { 
        static::creating(
           function ($model) {
            if(Auth::user()->user_type !=3)
            {
                if (Auth::check() && is_null($model->entity_id)) {
                    $model->entity_id = Auth::user()->entity->id;
                }
            }
            // dd(Auth::user()->entity,$model,Auth::user());
        }
      );
    }
}
