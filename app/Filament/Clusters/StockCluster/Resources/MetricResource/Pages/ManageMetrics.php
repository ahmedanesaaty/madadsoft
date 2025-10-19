<?php

namespace App\Filament\Clusters\StockCluster\Resources\MetricResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\MetricResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageMetrics extends ManageRecords
{
    protected static string $resource = MetricResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
