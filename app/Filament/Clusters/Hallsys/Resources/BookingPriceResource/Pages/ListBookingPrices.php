<?php

namespace App\Filament\Clusters\Hallsys\Resources\BookingPriceResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\BookingPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookingPrices extends ListRecords
{
    protected static string $resource = BookingPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
