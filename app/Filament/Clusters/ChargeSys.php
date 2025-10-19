<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;

class ChargeSys extends Cluster
{
    
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return trans('mada.navGroups.rechargeGroup'); 
    }

    public static function shouldRegisterNavigation(): bool
    {
        if (filament()->getCurrentPanel()->getId() === 'admin') {
            return true;
        }

        $tenant = filament()->getTenant();
        if (!$tenant) return false;

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::RECHARGE);
    }
    public static function getNavigationLabel(): string
    {
        return trans('recharge.cluster.charage');
    }

    public static function getLabel(): string
    {
        return trans('recharge.cluster.charage');
    }
    public static function getPluralLabel(): string
    {
        return trans('recharge.cluster.charage');
    }
    public static function getClusterBreadcrumb(): string
    {
        return trans('recharge.cluster.charage');
    }

}
