<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;


class AccountSecurityLevelScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        //

        $user = Auth::user();
      
        if(!is_null($user))
        {
         //   dd($user->security_level);
            $builder->where('security_level',"=<",$user->security_level);
        }
           
        else
        $builder->where('security_level',1);
    }
}
