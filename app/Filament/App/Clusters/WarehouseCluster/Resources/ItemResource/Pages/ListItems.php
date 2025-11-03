<?php

namespace App\Filament\App\Clusters\WarehouseCluster\Resources\ItemResource\Pages;

use App\Filament\App\Clusters\WarehouseCluster\Resources\ItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListItems extends ListRecords
{
    protected static string $resource = ItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
