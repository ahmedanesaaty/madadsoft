<?php

namespace App\Traits\Owner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
trait ShowOtherUserRecordsTrait
{
    //
    public static function bootShowOtherUserRecordsTrait()
    {
       // static::addGlobalScope(new EntityScope);

       static::addGlobalScope('OwnerScope', function (Builder $builder) {
        
            $model = $builder->getModel();
        $ability =Str::of( get_class($model))->afterLast('Models\\')->replace('\\', '')->snake()->replace('_', '::');
        $user = Auth::user();
       // dd("show_other_{$ability}",$user,$user->can("show_other_{$ability}"),Auth::user());
        if(!is_null($user) && !$user->can("show_other_{$ability}"))
        $builder->where('owner_id', $user->id);

     
        

    });
       
    }
}
