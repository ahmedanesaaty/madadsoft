<?php

namespace App\Filament\Clusters\TravelCluster\Resources\CitiesResource\Pages;

use App\Filament\Clusters\TravelCluster\Resources\CitiesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCities extends CreateRecord
{
    protected static string $resource = CitiesResource::class;
}