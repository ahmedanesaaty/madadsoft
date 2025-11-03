<?php

namespace App\Filament\App\Resources\Accounting\CashPurchaseResource\Pages;

use App\Filament\App\Resources\Accounting\CashPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCashPurchases extends ListRecords
{
    protected static string $resource = CashPurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
