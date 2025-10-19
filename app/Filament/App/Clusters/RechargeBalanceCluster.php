<?php

namespace App\Filament\App\Clusters;

use Filament\Clusters\Cluster;

class RechargeBalanceCluster extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'شحن الرصيد';
    }

    public static function getPluralLabel(): string
    {
        return 'شحن الرصيد';
    }

    public static function getLabel(): string
    {
        return 'شحن الرصيد';
    }

    public static function getClusterBreadcrumb(): string
    {
        return 'شحن الرصيد';
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('mada.navGroups.rechargeGroup'); // "شحن رصيد"
    }
}
