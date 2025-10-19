<?php

namespace App\Filament\App\Resources\EmployeeRoleResource\Pages;

use App\Filament\App\Resources\EmployeeRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEmployeeRoles extends ListRecords
{
    protected static string $resource = EmployeeRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

