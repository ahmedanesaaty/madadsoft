<?php

namespace App\Filament\Resources\ModuleRequestAdminResource\Pages;

use App\Filament\Resources\ModuleRequestAdminResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewModuleRequestAdmin extends ViewRecord
{
    protected static string $resource = ModuleRequestAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
