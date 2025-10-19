<?php

namespace App\Filament\Resources\NewTripResource\Pages;

use App\Filament\Resources\NewTripResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNewTrip extends EditRecord
{
    protected static string $resource = NewTripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
