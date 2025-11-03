<?php

namespace App\Filament\App\Resources\Accounting\ExchangeRateResource\Pages;

use App\Filament\App\Resources\Accounting\ExchangeRateResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageExchangeRate extends ManageRecords
{
    protected static string $resource = ExchangeRateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
