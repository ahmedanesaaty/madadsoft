<?php

namespace App\Filament\App\Resources\CurrencyCommissionResource\Pages;

use App\Filament\App\Resources\CurrencyCommissionResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions;

class ManageCurrencyCommissions extends ManageRecords
{
    protected static string $resource = CurrencyCommissionResource::class;

    protected static ?string $title = 'إدارة عمولات المبلغ';
    protected static ?string $navigationLabel = 'إدارة عمولات المبلغ';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إضافة')
                ->modalHeading('إضافة عمولة مبلغ')
                ->modalSubmitActionLabel('حفظ')
                ->modalWidth('3xl'),
        ];
    }
}
