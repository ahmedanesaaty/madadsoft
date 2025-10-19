<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\AdjustmentStockResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\AdjustmentStockResource\RelationManagers;
use App\Models\Stocks\AdjustmentStock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Traits\Stocks\StockDocResourceTrait;
class AdjustmentStockResource extends Resource
{
    use StockDocResourceTrait;
    protected static ?string $model = AdjustmentStock::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;

    protected static ?int $navigationSort =34;
    public static function getNavigationLabel(): string
    {
        return trans('stock.adjust.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.adjust.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.adjust.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.stockGroup');
    }

    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAdjustmentStocks::route('/'),
        ];
    }
}
