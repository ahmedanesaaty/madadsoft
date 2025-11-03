<?php

namespace App\Filament\App\Resources\HR\EntityEmployeeResource\Pages;

use App\Filament\App\Resources\HR\EntityEmployeeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEntityEmployee extends CreateRecord
{
    protected static string $resource = EntityEmployeeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // تأكيد ربط السجل بالتينانت الحالي
        $data['entity_id'] = $data['entity_id'] ?? optional(filament()->getTenant())->id;
        return $data;
    }
}
