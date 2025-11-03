<?php

namespace App\Filament\App\Resources\WhatsGroupResource\Pages;

use App\Filament\App\Resources\WhatsGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWhatsGroups extends ListRecords
{
    protected static string $resource = WhatsGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة مجموعة'),
        ];
    }
}
