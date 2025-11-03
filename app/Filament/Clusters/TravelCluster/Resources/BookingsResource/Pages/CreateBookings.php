<?php

namespace App\Filament\Clusters\TravelCluster\Resources\BookingsResource\Pages;

use App\Filament\Clusters\TravelCluster\Resources\BookingsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBookings extends CreateRecord
{
    protected static string $resource = BookingsResource::class;
}

