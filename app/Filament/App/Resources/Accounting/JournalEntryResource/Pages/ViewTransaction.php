<?php

namespace App\Filament\App\Resources\Accounting\JournalEntryResource\Pages;

use App\Filament\App\Resources\Accounting\JournalEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\traits\ViewRecordHeaderAction;
class ViewTransaction extends ViewRecord
{
    protected static string $resource = JournalEntryResource::class;
    use ViewRecordHeaderAction;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\EditAction::make(),
    //     ];
    // }
}
