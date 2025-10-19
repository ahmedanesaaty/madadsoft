<?php

namespace App\Filament\App\Resources\WhatsGroupResource\Pages;

use App\Filament\App\Resources\WhatsGroupResource;
use App\Filament\App\Resources\WhatsGroupResource\Widgets\SessionInfo;
use Filament\Resources\Pages\ManageRecords;

class ManageWhatsGroups extends ManageRecords
{
    protected static string $resource = WhatsGroupResource::class;

    protected function getHeaderWidgets(): array
    {
        return [SessionInfo::class];
    }
}
