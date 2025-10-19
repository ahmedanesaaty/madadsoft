<?php

namespace App\Traits;

use App\Models\Scopes\EntityScope as CustomScope;
use Illuminate\Database\Eloquent\Builder;

// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Scope;

use Illuminate\Support\Facades\Auth;
use IFRS\Scopes\EntityScope;


trait BranchSegregatingTrait
{
    //
    public static function bootBranchSegregatingTrait()
    {
        static::addGlobalScope('IFRS\Scopes\EntityScope', function (Builder $builder) {
            $model = $builder->getModel();
            $user = Auth::user();
            $builder->withoutGlobalScope(EntityScope::class);
            if (!is_null($model->entity_id)) {
                $builder->where($model->getTable() . '.entity_id', $model->entity_id);
            } elseif (!is_null($user)) {
                $builder->where($model->getTable() . '.entity_id', $user->entity->id);
            }
        });
    }
}
