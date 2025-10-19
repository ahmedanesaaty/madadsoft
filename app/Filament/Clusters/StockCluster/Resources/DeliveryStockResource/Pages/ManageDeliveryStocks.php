<?php

namespace App\Filament\Clusters\StockCluster\Resources\DeliveryStockResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\DeliveryStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDeliveryStocks extends ManageRecords
{
    protected static string $resource = DeliveryStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
