<?php

namespace App\Filament\App\Resources\Accounting\CashPurchaseResource\Pages;

use App\Filament\App\Resources\Accounting\CashPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Traits\Journal\UpdateLineItemTrait;

class EditCashPurchase extends EditRecord
{
    protected static string $resource = CashPurchaseResource::class;
use UpdateLineItemTrait;
    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
