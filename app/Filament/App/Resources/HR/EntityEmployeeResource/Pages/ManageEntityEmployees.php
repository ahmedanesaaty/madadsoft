<?php

namespace App\Filament\App\Resources\HR\EntityEmployeeResource\Pages;

use App\Filament\App\Resources\HR\EntityEmployeeResource;
use Filament\Resources\Pages\ManageRecords;

class ManageEntityEmployees extends ManageRecords
{
    protected static string $resource = EntityEmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
