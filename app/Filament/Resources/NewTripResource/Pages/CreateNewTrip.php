<?php

namespace App\Filament\Resources\NewTripResource\Pages;

use App\Filament\Resources\NewTripResource;
// use App\Filament\Resources\NewTripResource as ResourcesNewTripResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewTrip extends CreateRecord
{
    protected static string $resource = NewTripResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
