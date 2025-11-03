<?php

namespace App\Filament\App\Resources\Accounting\JournalEntryResource\Pages;

use App\Filament\App\Resources\Accounting\JournalEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransactions extends ListRecords
{
    protected static string $resource = JournalEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->createAnother(false),
        ];
    }
}
