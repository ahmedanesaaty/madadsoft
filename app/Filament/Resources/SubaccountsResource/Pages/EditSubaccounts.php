<?php

namespace App\Filament\Resources\SubaccountsResource\Pages;

use App\Filament\Resources\SubaccountsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubaccounts extends EditRecord
{
    protected static string $resource = SubaccountsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
