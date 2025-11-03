<?php

namespace App\Filament\App\Resources\ModuleRequestResource\Pages;

use App\Filament\App\Resources\ModuleRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewModuleRequest extends ViewRecord
{
    protected static string $resource = ModuleRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->visible(fn () => $this->record->status === 'denied'),
        ];
    }
}
