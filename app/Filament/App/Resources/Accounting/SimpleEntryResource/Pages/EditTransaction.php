<?php

namespace App\Filament\App\Resources\Accounting\SimpleEntryResource\Pages;

use App\Filament\App\Resources\Accounting\SimpleEntryResource;
use Filament\Actions;
use App\Models\LineItem;
use Filament\Resources\Pages\EditRecord;
use App\Traits\Journal\UpdateLineItemTrait;
class EditTransaction extends EditRecord
{
    use UpdateLineItemTrait;
    protected static string $resource = SimpleEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
