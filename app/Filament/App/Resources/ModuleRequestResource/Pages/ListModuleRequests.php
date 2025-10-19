<?php

namespace App\Filament\App\Resources\ModuleRequestResource\Pages;

use App\Filament\App\Resources\ModuleRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListModuleRequests extends ListRecords
{
    protected static string $resource = ModuleRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('طلب نظام جديد')
                ->icon('heroicon-m-plus'),
        ];
    }
}
