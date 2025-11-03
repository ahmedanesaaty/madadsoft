<?php

namespace App\Filament\Resources\SubaccountsResource\Pages;

use App\Filament\Resources\SubaccountsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubaccounts extends ListRecords
{
    protected static string $resource = SubaccountsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
