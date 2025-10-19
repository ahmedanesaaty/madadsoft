<?php

namespace App\Filament\App\Resources\EmployeeActivityResource\Pages;

use App\Filament\App\Resources\EmployeeActivityResource;
use Filament\Resources\Pages\ListRecords;

class ListEmployeeActivities extends ListRecords
{
    protected static string $resource = EmployeeActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

