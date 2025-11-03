<?php

namespace App\Filament\App\Resources\Accounting\CashSaleResource\Pages;

use App\Filament\App\Resources\Accounting\CashSaleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Traits\Journal\UpdateLineItemTrait;

class EditCashSale extends EditRecord
{
    use UpdateLineItemTrait;
    protected static string $resource = CashSaleResource::class;
    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
