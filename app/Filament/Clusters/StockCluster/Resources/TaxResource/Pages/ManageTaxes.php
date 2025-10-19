<?php

namespace App\Filament\Clusters\StockCluster\Resources\TaxResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\TaxResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTaxes extends ManageRecords
{
    protected static string $resource = TaxResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
