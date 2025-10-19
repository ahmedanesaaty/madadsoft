<?php

namespace App\Filament\Clusters\StockCluster\Resources\OpeningStockResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\OpeningStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageOpeningStocks extends ManageRecords
{
    protected static string $resource = OpeningStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
