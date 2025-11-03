<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class TravelCluster extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?int $navigationSort = 2;
    
    public static function getNavigationLabel(): string
    {
        return trans('travel.cluster.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('travel.cluster.plural');
    }

    public static function getLabel(): string
    {
        return trans('travel.cluster.single');
    }

    public static function getClusterBreadcrumb(): string
    {
        return trans('travel.cluster.breadcrumb');
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('travel.cluster.navgroup');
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

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::TRAVEL);
    }
}
