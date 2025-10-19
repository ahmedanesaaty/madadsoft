<?php

namespace App\Filament\Clusters\ChargeSys\Resources\UserResource\Pages;

use App\Filament\Clusters\ChargeSys\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
