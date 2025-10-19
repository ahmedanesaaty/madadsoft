<?php

namespace App\Filament\App\Resources\WhatsTransferResource\Pages;

use App\Filament\App\Resources\WhatsTransferResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWhatsTransfers extends ManageRecords
{
    protected static string $resource = WhatsTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
