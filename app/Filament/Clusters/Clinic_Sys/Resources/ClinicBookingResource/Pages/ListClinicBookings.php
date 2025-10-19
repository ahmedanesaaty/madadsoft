<?php



namespace App\Filament\Clusters\Clinic_Sys\Resources\ClinicBookingResource\Pages;
use App\Filament\Clusters\Clinic_Sys\Resources\ClinicBookingResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Actions;

class ListClinicBookings extends ListRecords
{
    protected static string $resource = ClinicBookingResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
