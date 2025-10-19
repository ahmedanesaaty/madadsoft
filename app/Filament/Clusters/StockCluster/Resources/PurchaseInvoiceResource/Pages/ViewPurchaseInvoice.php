<?php

namespace App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPurchaseInvoice extends ViewRecord
{
    protected static string $resource = PurchaseInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
