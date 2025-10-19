<?php

namespace App\Filament\Resources\TripsPriceResource\Pages;

use App\Filament\TripsPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTripsPrice extends EditRecord
{
    // protected static string $resource = TripsPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
