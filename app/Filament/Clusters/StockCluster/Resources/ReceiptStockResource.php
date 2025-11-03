<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\ReceiptStockResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\ReceiptStockResource\RelationManagers;
use App\Models\Stocks\ReceiptStock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Traits\Stocks\StockDocResourceTrait;
class ReceiptStockResource extends Resource
{
    use StockDocResourceTrait;
    protected static ?string $model = ReceiptStock::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    public static function getNavigationLabel(): string
    {
        return trans('stock.receipt.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.receipt.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.receipt.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.purchaseGroup');
    }

   
    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageReceiptStocks::route('/'),
        ];
    }
}
