<?php

namespace App\Filament\Plugins;
use App\Filament\Actions\AccountNotificationsAction;
use App\Filament\Forms\Components\Role;
use TomatoPHP\FilamentAccounts\Filament\Resources\AccountResource;

use TomatoPHP\FilamentAccounts\FilamentAccountsPlugin as BaseFilamentAccountsPlugin;
use Filament\Panel;

class FilamentAccountsPlugin extends BaseFilamentAccountsPlugin{


    public bool $useRole=false;
    public function useRole(bool $useRole = true): static
    {
        $this->useRole = $useRole;

        return $this;
    }


    public function boot(Panel $panel): void
{
    //dd($this->useNotifications);
    if ($this->useNotifications) {
        AccountResource\Table\AccountActions::register(AccountNotificationsAction::make());

    }
    if ($this->useRole) {
        AccountResource\Form\AccountForm::register(Role::make());

    }
    parent::boot($panel);

}
public function register(Panel $panel): void
{
    $resources = [
        CustomResources\AccountResource::class,
    ];

    if ($this->useTypes) {
        $panel->pages([
            AccountResource\Pages\AccountTypes::class,
        ]);
    }

    $panel->resources($resources);
}



public static function make(): FilamentAccountsPlugin
{
    return new FilamentAccountsPlugin;
}

}
?>
