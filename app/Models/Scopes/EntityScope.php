<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

use Illuminate\Support\Facades\Auth;

// use IFRS\Scopes\EntityScope as IfEntityScope;

class EntityScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        //
        $user = Auth::user();
        // $builder->withoutGlobalScope(IfEntityScope::class);
        if(!is_null($model->entity_id)){
            $builder->where($model->getTable().'.entity_id', $model->entity_id);
        }elseif(!is_null($user)){
            $builder->where($model->getTable().'.entity_id', $user->entity->id??1);
        }
    }
}
