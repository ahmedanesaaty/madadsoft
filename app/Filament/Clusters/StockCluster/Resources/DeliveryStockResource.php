<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\DeliveryStockResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\DeliveryStockResource\RelationManagers;
use App\Models\Stocks\DeliveryStock;

use Filament\Resources\Resource;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Traits\Stocks\StockDocResourceTrait;

class DeliveryStockResource extends Resource
{
    use StockDocResourceTrait;
    protected static ?string $model = DeliveryStock::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    public static function getNavigationLabel(): string
    {
        return trans('stock.delivery.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.delivery.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.delivery.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.salesGroup');
    }
   
    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDeliveryStocks::route('/'),
        ];
    }
}
