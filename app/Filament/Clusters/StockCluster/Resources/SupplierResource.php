<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\SupplierResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\SupplierResource\RelationManagers;
use App\Models\Parties\Supplier;

use Filament\Resources\Resource;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Traits\Stocks\PartyResourceTrait;

class SupplierResource extends Resource
{
    use PartyResourceTrait;
    protected static ?string $model = Supplier::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    protected static $lng ="party.supplier.";


   
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.purchaseGroup');
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSuppliers::route('/'),
        ];
    }
}
