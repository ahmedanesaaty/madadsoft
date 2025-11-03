<?php

namespace App\Filament\Clusters\StockCluster\Resources\LocationResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\LocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageLocations extends ManageRecords
{
    protected static string $resource = LocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
