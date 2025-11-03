<?php

namespace App\Filament\Resources\NewTripResource\Pages;

use App\Filament\Resources\NewTripResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewTrips extends ListRecords
{
    protected static string $resource = NewTripResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
