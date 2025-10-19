<?php

namespace App\Filament\Clusters\Hallsys\Resources\HallBookingResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\HallBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;

class ViewHallBooking extends ViewRecord
{
    protected static string $resource = HallBookingResource::class;

    protected function getActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
