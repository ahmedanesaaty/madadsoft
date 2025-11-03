<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class CompanyScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        //
        $user = Auth::user();
        // dd('ifrs scope', $user);

        //dd($user, $model);
        if($user->company_id)
            if(!is_null($model->company_id)){
                $builder->where($model->getTable().'.company_id', $model->company_id);
              //  dd('ddd');
            }elseif(!is_null($user)){
              //  dd('ssss');
                $builder->where($model->getTable().'.company_id', $user->company_id);
            }
          
    }
}
