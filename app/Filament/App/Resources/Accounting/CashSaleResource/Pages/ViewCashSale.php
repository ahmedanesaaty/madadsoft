<?php

namespace App\Filament\App\Resources\Accounting\CashSaleResource\Pages;

use App\Filament\App\Resources\Accounting\CashSaleResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Traits\Journal\ViewLineItemTrait;
use App\Traits\ViewRecordHeaderAction;
class ViewCashSale extends ViewRecord
{
    use ViewLineItemTrait;
    use ViewRecordHeaderAction;
    protected static string $resource = CashSaleResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\EditAction::make(),
    //     ];
    // }
}
