<?php

namespace App\Filament\Clusters\StockCluster\Resources\ItemResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\ItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageInventories extends ManageRecords
{
    protected static string $resource = ItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
