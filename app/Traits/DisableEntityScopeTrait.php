<?php

namespace App\Traits;
use IFRS\Scopes\EntityScope;
use Illuminate\Database\Eloquent\Builder;

trait DisableEntityScopeTrait
{
    //

    public static function bootDisableEntityScopeTrait()
    {
       // static::addGlobalScope(new EntityScope);

        static::addGlobalScope('IFRS\Scopes\EntityScope', function (Builder $builder) {
            $builder->withoutGlobalScope(EntityScope::class);
        });
    }
}
