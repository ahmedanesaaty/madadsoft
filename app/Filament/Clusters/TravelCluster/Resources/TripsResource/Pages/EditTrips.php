<?php

namespace App\Filament\Clusters\TravelCluster\Resources\TripsResource\Pages;

use App\Filament\Clusters\TravelCluster\Resources\TripsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTrips extends EditRecord
{
    protected static string $resource = TripsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
