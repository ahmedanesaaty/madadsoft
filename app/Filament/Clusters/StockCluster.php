<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class StockCluster extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return trans('mada.navGroups.warehouseGroup'); // "نظام المخازن"
    }

    public static function shouldRegisterNavigation(): bool
    {
        // في الأدمن: دائماً مرئي
        if (filament()->getCurrentPanel()->getId() === 'admin') {
            return true;
        }

        // في App: فقط إذا كان مرخص
        $tenant = filament()->getTenant();
        if (!$tenant) return false;

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::STOCK);
    }
    public static function getNavigationLabel(): string
    {
        return trans('mada.cluster.inventory');
    }

    public static function getClusterBreadcrumb(): string
    {
       return trans('mada.cluster.inventory');
    }
}
