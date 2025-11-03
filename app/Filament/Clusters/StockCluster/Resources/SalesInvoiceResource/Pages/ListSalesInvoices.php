<?php

namespace App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSalesInvoices extends ListRecords
{
    protected static string $resource = SalesInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
