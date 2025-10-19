<?php

namespace App\Traits;

use App\Models\Scopes\EntityScope as CustomScope;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Support\Facades\Auth;
use IFRS\Scopes\EntityScope;
use Filament\Facades\Filament;
use App\Models\Accounts\Entity;

trait EntityScopeTrait
{
    //
    public static function bootEntityScopeTrait()
    {
        

        static::addGlobalScope('IFRS\Scopes\EntityScope', function (Builder $builder) {
            $model = $builder->getModel();
            $builder->withoutGlobalScope(EntityScope::class);
            if (Auth::guard('accounts')->check()) {
                $user = Auth::guard('accounts')->user();
                // dd(Filament::getTenant(), $user,$user->entity);
                if ($user->entity)
                    $builder->where($model->getTable() . '.entity_id', $user->entity->id);
            }

            if (Auth::guard('web')->check()) {
                $user = Auth::guard('web')->user();
                // dd(Filament::getTenant(), $user,$user->entity);
                if ($user->entity)
                    // $model->entity_id =
                        $builder->where($model->getTable() . '.entity_id', $user->entity->id);
            }
        });
    }
    public function entity()
    {
        // dd('user brANCH',$this);
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }
}
