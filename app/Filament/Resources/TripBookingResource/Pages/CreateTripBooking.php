<?php

namespace App\Filament\Resources\TripBookingResource\Pages;
// namespace App\Filament\Resources\TripsPriceResource\Pages;

use App\Filament\Resources\TripBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTripBooking extends CreateRecord
{
    protected static string $resource = TripBookingResource::class;
}
