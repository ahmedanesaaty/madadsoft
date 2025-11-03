<?php

namespace App\Filament\Clusters\TravelCluster\Resources\TripsResource\Pages;

use App\Filament\Clusters\TravelCluster\Resources\TripsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTrips extends CreateRecord
{
    protected static string $resource = TripsResource::class;
}
