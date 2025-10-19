<?php

namespace App\Traits;
use Illuminate\Support\Facades\Auth;

trait SetModelEntityTrait
{
    //
    public static function bootSetModelEntityTrait()
    {
       // static::addGlobalScope(new EntityScope);

       static::creating(
        function ($model) {    
            if (Auth::check() && is_null($model->entity_id)) {
                $model->entity_id = Auth::user()->entity_id;
                
            }
          // dd($model);

        }
    );
  }
}
