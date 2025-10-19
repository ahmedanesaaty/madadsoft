<?php

namespace App\Filament\Clusters\StockCluster\Resources\ReceiptStockResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\ReceiptStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageReceiptStocks extends ManageRecords
{
    protected static string $resource = ReceiptStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
