<?php

namespace App\Filament\Clusters\Hallsys\Resources\EvenetTypeResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\EvenetTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEvenetType extends EditRecord
{
    protected static string $resource = EvenetTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
