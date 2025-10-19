<?php

namespace App\Filament\Clusters\Hallsys\Resources\BookingPriceResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\BookingPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookingPrice extends EditRecord
{
    protected static string $resource = BookingPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    // protected function getActions(): array
    // {
    //     return [
    //         Actions\DeleteAction::make(),
    //     ];
    // }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['amountAfterRebate'] = $data['amount'] - $data['rebate'];
        return $data;
    }
}
