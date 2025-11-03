<?php

namespace App\Filament\Clusters\Hallsys\Resources\BookingPriceResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\BookingPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBookingPrice extends CreateRecord
{
    protected static string $resource = BookingPriceResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['amountAfterRebate'] = $data['amount'] - $data['rebate'];
        return $data;
    }
}
