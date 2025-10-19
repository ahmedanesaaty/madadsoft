<?php

namespace App\Filament\Clusters\Hallsys\Resources\HallBookingResource\Pages;
// namespace App\Filament\Clusters\Hallsys\Resources;
use App\Filament\Clusters\Hallsys\Resources\HallBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateHallBooking extends CreateRecord
{
    protected static string $resource = HallBookingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['hall_id'] = request()->query('hall_id', $data['hall_id'] ?? null);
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
        Log::info("Hall ID received ff: " . request()->route('hall_id'));
        Log::info("Hall ID received ff2: " . request()->route('hall_id'));

        // Optional: Log or use the hall_id for debugging
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');

   }
}
