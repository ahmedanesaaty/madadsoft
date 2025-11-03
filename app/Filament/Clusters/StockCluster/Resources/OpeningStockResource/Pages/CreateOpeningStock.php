<?php

namespace App\Filament\Clusters\StockCluster\Resources\OpeningStockResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\OpeningStockResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOpeningStock extends CreateRecord
{
    protected static string $resource = OpeningStockResource::class;
}
