<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use BezhanSalleh\FilamentShield\Support\Utils;

trait AssignSuperAdminRoleTrait
{

    public static function bootAssignSuperAdminRoleTrait()
    {
        static::created(function ($record) {
            $role = Utils::getRoleModel()::findByName(Utils::getSuperAdminName());

            // $role = Utils::getRoleModel()::firstOrCreate(
            //     ['name' =>  Utils::getSuperAdminName()],
            //     ['guard_name' => Utils::getFilamentAuthGuard()],
            //     ['entity_id' => $record->company_id]
            // );

            //dd($role,$record);
            if (!$role)
                $role = Utils::getRoleModel()::create([
                    'name' =>  Utils::getSuperAdminName(),
                    'guard_name' => Utils::getFilamentAuthGuard()
                ]);
            $record->roles()->attach($role->id, ['entity_id' => $record->company_id]);
            //  $record->assignRole("super_admin",Auth::user()->entity_);
        });
    }
}
