<?php

namespace App\Filament\App\Resources\WhatsGroupResource\Pages;

use App\Filament\App\Resources\WhatsGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWhatsGroup extends EditRecord
{
    protected static string $resource = WhatsGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
