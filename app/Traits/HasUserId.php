<?php

namespace App\Traits;
use Illuminate\Support\Facades\Auth;

trait HasUserId
{
    //
    public static function bootHasUserId()
    {
       // static::addGlobalScope(new EntityScope);

        static::creating(
            function ($model) {    
                if (Auth::check() && is_null($model->user_id)) {
                    $model->user_id =Auth::user()->id;                    
                } 

            }
        );
        return null;
    }
}
