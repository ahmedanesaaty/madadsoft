<?php

namespace App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource\Pages;

use App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClinics extends ListRecords
{
    protected static string $resource = ClinicsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
