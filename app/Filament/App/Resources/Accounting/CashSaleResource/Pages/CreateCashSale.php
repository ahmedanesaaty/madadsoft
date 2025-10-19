<?php

namespace App\Filament\App\Resources\Accounting\CashSaleResource\Pages;

use App\Filament\App\Resources\Accounting\CashSaleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Traits\Journal\CreateLineItemTrait;
class CreateCashSale extends CreateRecord
{
    use CreateLineItemTrait;
    protected static string $resource = CashSaleResource::class;
}
