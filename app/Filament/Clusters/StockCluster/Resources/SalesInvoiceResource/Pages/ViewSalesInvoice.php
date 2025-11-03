<?php

namespace App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSalesInvoice extends ViewRecord
{
    protected static string $resource = SalesInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
