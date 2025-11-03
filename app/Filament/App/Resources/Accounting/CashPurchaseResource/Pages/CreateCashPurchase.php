<?php

namespace App\Filament\App\Resources\Accounting\CashPurchaseResource\Pages;

use App\Filament\App\Resources\Accounting\CashPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Traits\Journal\CreateLineItemTrait;

class CreateCashPurchase extends CreateRecord
{
    use CreateLineItemTrait;
    protected static string $resource = CashPurchaseResource::class;
}
