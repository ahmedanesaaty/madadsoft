<?php


namespace App\Filament\Resources\CitysResource\Pages;

use App\Filament\Resources\CitysResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCitys extends EditRecord
{
    protected static string $resource = CitysResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
