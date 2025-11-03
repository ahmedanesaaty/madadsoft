<?php

namespace App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Traits\Stocks\InvoiceResourceTrait;
class CreatePurchaseInvoice extends CreateRecord
{
    use InvoiceResourceTrait;
    protected static string $resource = PurchaseInvoiceResource::class;
    

}
