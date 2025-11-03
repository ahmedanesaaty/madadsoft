<?php

namespace App\Filament\Resources\TripsPriceResource\Pages;

use App\Filament\TripsPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTripsPrices extends ListRecords
{
    // protected static string $resource = TripsPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
