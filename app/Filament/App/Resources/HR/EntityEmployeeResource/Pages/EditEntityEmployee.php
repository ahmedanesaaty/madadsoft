<?php

namespace App\Filament\App\Resources\HR\EntityEmployeeResource\Pages;

use App\Filament\App\Resources\HR\EntityEmployeeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEntityEmployee extends EditRecord
{
    protected static string $resource = EntityEmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['entity_id'] = $data['entity_id'] ?? optional(filament()->getTenant())->id;
        return $data;
    }
}
