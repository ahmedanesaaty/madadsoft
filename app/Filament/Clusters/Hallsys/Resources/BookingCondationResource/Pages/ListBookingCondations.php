<?php

namespace App\Filament\Clusters\Hallsys\Resources\BookingCondationResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\BookingCondationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookingCondations extends ListRecords
{
    protected static string $resource = BookingCondationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
