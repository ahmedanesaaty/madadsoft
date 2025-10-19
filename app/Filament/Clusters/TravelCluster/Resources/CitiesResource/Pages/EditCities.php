<?php

namespace App\Filament\Clusters\TravelCluster\Resources\CitiesResource\Pages;

use App\Filament\Clusters\TravelCluster\Resources\CitiesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCities extends EditRecord
{
    protected static string $resource = CitiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}