<?php

namespace App\Filament\Clusters\TravelCluster\Resources\BookingsResource\Pages;

use App\Filament\Clusters\TravelCluster\Resources\BookingsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookings extends EditRecord
{
    protected static string $resource = BookingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

