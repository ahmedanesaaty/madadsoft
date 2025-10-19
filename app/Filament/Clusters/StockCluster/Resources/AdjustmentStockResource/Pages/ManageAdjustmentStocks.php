<?php

namespace App\Filament\Clusters\StockCluster\Resources\AdjustmentStockResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\AdjustmentStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageAdjustmentStocks extends ManageRecords
{
    protected static string $resource = AdjustmentStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
