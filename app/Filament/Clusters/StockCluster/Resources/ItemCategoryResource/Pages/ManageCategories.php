<?php

namespace App\Filament\Clusters\StockCluster\Resources\ItemCategoryResource\Pages;

use App\Filament\Clusters\StockCluster\Resources\ItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageCategories extends ManageRecords
{
    protected static string $resource = ItemCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
