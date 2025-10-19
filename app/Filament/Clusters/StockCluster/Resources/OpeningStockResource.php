<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\OpeningStockResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\OpeningStockResource\RelationManagers;
use App\Models\Stocks\OpeningStock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Traits\Stocks\StockDocResourceTrait;


class OpeningStockResource extends Resource
{ use StockDocResourceTrait;
    protected static ?string $model = OpeningStock::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort =33 ;


    protected static ?string $cluster = StockCluster::class;

    public static function getNavigationLabel(): string
    {
        return trans('stock.opening.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.opening.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.opening.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.stockGroup');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    // public static function getPages(): array
    // {
    //     return [
    //         'index' => Pages\ListOpeningStocks::route('/'),
    //         'create' => Pages\CreateOpeningStock::route('/create'),
    //         'view' => Pages\ViewOpeningStock::route('/{record}'),
    //         'edit' => Pages\EditOpeningStock::route('/{record}/edit'),
    //     ];
    // }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageOpeningStocks::route('/'),
        ];
    }
}
