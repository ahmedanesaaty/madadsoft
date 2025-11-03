<?php

namespace App\Filament\App\Resources\Accounting\SimpleEntryResource\Pages;

use App\Filament\App\Resources\Accounting\SimpleEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransactions extends ListRecords
{
    protected static string $resource = SimpleEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->createAnother(false),
        ];
    }
}
