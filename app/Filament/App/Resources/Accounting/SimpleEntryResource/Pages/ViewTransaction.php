<?php

namespace App\Filament\App\Resources\Accounting\SimpleEntryResource\Pages;

use App\Filament\App\Resources\Accounting\SimpleEntryResource;
use Filament\Actions;
use App\Traits\Journal\ViewLineItemTrait;
use Filament\Resources\Pages\ViewRecord;
use App\traits\ViewRecordHeaderAction;

class ViewTransaction extends ViewRecord
{
    use ViewLineItemTrait;
    use ViewRecordHeaderAction;
    protected static string $resource = SimpleEntryResource::class;
    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\EditAction::make(),
    //     ];
    // }
}
