<?php

namespace App\Filament\App\Resources\Accounting\AccountResource\Pages;

use App\Filament\App\Resources\Accounting\AccountResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use TomatoPHP\FilamentApi\Traits\InteractWithAPI;

class ListAccounts extends ListRecords
{
    use InteractWithAPI;
    protected static string $resource = AccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->createAnother(false),
        ];
    }
}
