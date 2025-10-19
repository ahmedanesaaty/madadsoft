<?php

namespace App\Filament\Resources\TransactionnResource\Pages;

use App\Filament\Resources\TransactionnResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransactionn extends EditRecord
{
    protected static string $resource = TransactionnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
