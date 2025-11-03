<?php

namespace App\Filament\Plugins\CustomResources;
use TomatoPHP\FilamentAccounts\Filament\Resources\AccountResource as BaseAccountResource;
use TomatoPHP\FilamentAccounts\Filament\Resources\AccountResource\Pages;
// use App\Filament\Plugins\CustomResources\CreateAccount;

class AccountResource extends BaseAccountResource
{
     public static function getPages(): array
    {
        return config('filament-accounts.simple') ? [
            'index' => Pages\ManageAccounts::route('/'),
        ] : [
            'index' => Pages\ListAccounts::route('/'),
            'create' => CreateAccount::route('/create'),
            'edit' => Pages\EditAccount::route('/{record}/edit'),
            'view' => Pages\ViewAccount::route('/{record}'),
        ];
    }

}

?>