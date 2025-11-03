<?php


namespace App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource\Pages;
use App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource;

use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Actions;

class ListBookingUsers extends ListRecords
{
    protected static string $resource = BookingUserResource::class;

    // protected function getActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
