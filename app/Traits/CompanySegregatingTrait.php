<?php

namespace App\Traits;

use App\Models\Scopes\CompanyScope;
use Illuminate\Support\Facades\Auth;
use IFRS\Scopes\EntityScope;
use Illuminate\Database\Eloquent\Builder;

trait CompanySegregatingTrait
{
    //
    // use DisableEntityScopeTrait;
    public static function bootCompanySegregatingTrait()
    {
        static::addGlobalScope('IFRS\Scopes\EntityScope', function (Builder $builder) {
            $builder->withoutGlobalScope(EntityScope::class);
        });
        // dd('company seg');
        // dd( Auth::user()->company_id, Auth::user()->entity);
        static::addGlobalScope(new CompanyScope);

        static::creating(
            function ($model) {


                if (Auth::user()->user_type != 3) {
                    if (Auth::check() && is_null($model->company_id)) {
                        $model->company_id = Auth::user()->company_id;
                    }
                    // if (Auth::check() && is_null($model->entity_id)) {
                    //     $model->entity_id = Auth::user()->entity->id;
                    // }
                }
                // dd(Auth::user()->entity,$model,Auth::user());
            }
        );

        return null;
    }

    /**
     * Model's Parent Entity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    // public function company()
    // {
    //     return $this->BelongsTo(Company::class);
    // }
}
