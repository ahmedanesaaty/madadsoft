<?php

namespace App\Filament\Forms\Components;

use Filament\Forms;
use TomatoPHP\FilamentAccounts\Filament\Resources\AccountResource\Form\Components\Component;
use Illuminate\Database\Eloquent\Model;
use Filament\Facades\Filament;

class Role extends Component
{
    public static function make(): Forms\Components\Field
    {
       
        //  dd( getPermissionsTeamId());
//         if (Filament::hasTenancy()) {
//           //  dd(Filament::getTenant());
//            setPermissionsTeamId(Filament::getTenant());
           
//         }
// dd( getPermissionsTeamId());
            return Forms\Components\Select::make('roles')
            ->relationship('roles', 'name')
            ->saveRelationshipsUsing(function (Model $record, $state) {
                 $record->roles()->syncWithPivotValues($state, [config('permission.column_names.team_foreign_key') => getPermissionsTeamId()]);
            })
           ->multiple()
           ->preload()
           ->required()
         //  ->searchable()
           ;
    }
}
