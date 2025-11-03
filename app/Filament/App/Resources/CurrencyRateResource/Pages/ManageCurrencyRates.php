<?php

namespace App\Filament\App\Resources\CurrencyRateResource\Pages;

use App\Filament\App\Resources\CurrencyRateResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageCurrencyRates extends ManageRecords
{
    protected static string $resource = CurrencyRateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إضافة سعر')
                ->modalHeading('إضافة سعر صرف'),
        ];
    }

    public function getTitle(): string
    {
        return 'مصارفة أسعار العملات';
    }
}
