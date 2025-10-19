<?php

namespace App\Filament\Clusters\Hallsys\Resources\HallBookingResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\HallBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHallBookings extends ListRecords
{
    protected static string $resource = HallBookingResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
