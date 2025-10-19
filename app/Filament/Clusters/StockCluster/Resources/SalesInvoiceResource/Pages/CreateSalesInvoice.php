<?php

namespace App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Traits\Stocks\InvoiceResourceTrait;
class CreateSalesInvoice extends CreateRecord
{
    use InvoiceResourceTrait;
    protected static string $resource = SalesInvoiceResource::class;
}
