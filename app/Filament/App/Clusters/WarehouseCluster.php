<?php

namespace App\Filament\App\Clusters;

use Filament\Clusters\Cluster;

class WarehouseCluster extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'المخازن';
    }

    public static function getPluralLabel(): string
    {
        return 'المخازن';
    }

    public static function getLabel(): string
    {
        return 'المخازن';
    }

    public static function getClusterBreadcrumb(): string
    {
        return 'المخازن';
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('mada.navGroups.warehouseGroup'); // "نظام المخازن"
    }

    public static function getHomeUrl(): ?string
    {
        return \App\Filament\Clusters\StockCluster\Pages\Overview::getUrl();
    }
}
