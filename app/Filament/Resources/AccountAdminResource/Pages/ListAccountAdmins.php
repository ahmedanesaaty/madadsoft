<?php

namespace App\Filament\Resources\AccountAdminResource\Pages;

use App\Filament\Resources\AccountAdminResource;
use Filament\Resources\Pages\ListRecords;

class ListAccountAdmins extends ListRecords
{
    protected static string $resource = AccountAdminResource::class;

    protected function getHeaderWidgets(): array
    {
        return [];
    }
}
