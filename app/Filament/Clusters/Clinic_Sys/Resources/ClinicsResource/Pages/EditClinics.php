<?php

namespace App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource\Pages;

use App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditClinics extends EditRecord
{
    protected static string $resource = ClinicsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
