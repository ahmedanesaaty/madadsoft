<?php

namespace App\Filament\App\Resources\Accounting\CashSaleResource\Pages;

use App\Filament\App\Resources\Accounting\CashSaleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCashSales extends ListRecords
{
    protected static string $resource = CashSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
