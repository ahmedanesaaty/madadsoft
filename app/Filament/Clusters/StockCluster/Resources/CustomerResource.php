<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\CustomerResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\CustomerResource\RelationManagers;
use App\Models\Parties\Customer;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Traits\Stocks\PartyResourceTrait;

class CustomerResource extends Resource
{
    use PartyResourceTrait;

    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    protected static $lng ="party.customer.";
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.salesGroup');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCustomers::route('/'),
        ];
    }
}
