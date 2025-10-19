<?php



namespace App\Filament\Clusters\Clinic_Sys\Resources\ClinicBookingResource\Pages;
use App\Filament\Clusters\Clinic_Sys\Resources\ClinicBookingResource;

use Filament\Resources\Pages\EditRecord;
use Filament\Pages\Actions;

class EditClinicBooking extends EditRecord
{
    protected static string $resource = ClinicBookingResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
