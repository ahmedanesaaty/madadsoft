<?php


namespace App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource\Pages;
use App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateBookingUser extends CreateRecord
{
    protected static string $resource = BookingUserResource::class;

    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['clinic_id'] = request()->query('clinic_id', $data['clinic_id'] ?? null);
        // $data['booking_number'] = 'BK-' . strtoupper(uniqid());
        return $data;
    }


    // protected function mutateFormDataBeforeCreate(array $data): array
    // {
    //     // Retrieve hall_id from the route
    //     $data['hall_id'] = request()->route('hall_id');

    //     return $data;
    // }

    public function mount(): void
    {
        parent::mount();
        Log::info("Hall ID received ff: " . request()->route('clinic_id'));
        Log::info("Hall ID received ff2: " . request()->route('clinic_id'));

        // Optional: Log or use the hall_id for debugging
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');

   }
}
