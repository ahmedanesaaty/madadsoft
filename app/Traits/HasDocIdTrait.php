<?php

namespace App\Traits;
use Illuminate\Support\Facades\Auth;

trait HasDocIdTrait
{
    //

    abstract protected static function nextDocId():int;

    public static function bootHasDocIdTrait()
    {
       // static::addGlobalScope(new EntityScope);

        static::creating(
            function ($model) {
                if (Auth::check() && is_null($model->doc_id)) {
                    $model->doc_id =self::nextDocId();
                }

            }
        );
        // return null;
    }
}
