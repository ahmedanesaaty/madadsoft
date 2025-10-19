<?php

namespace App\Filament\App\Resources\Accounting\JournalEntryResource\Pages;

use App\Filament\App\Resources\Accounting\JournalEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransaction extends EditRecord
{
    protected static string $resource = JournalEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
