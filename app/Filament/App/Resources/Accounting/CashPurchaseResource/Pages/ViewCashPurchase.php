<?php

namespace App\Filament\App\Resources\Accounting\CashPurchaseResource\Pages;

use App\Filament\App\Resources\Accounting\CashPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Traits\Journal\ViewLineItemTrait;
use App\Traits\ViewRecordHeaderAction;
class ViewCashPurchase extends ViewRecord
{
    use ViewLineItemTrait;
    use ViewRecordHeaderAction;
    protected static string $resource = CashPurchaseResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\EditAction::make(),
    //     ];
    // }
}
