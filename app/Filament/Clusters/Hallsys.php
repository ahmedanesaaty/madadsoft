<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Hallsys extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return trans('mada.navGroups.hallsGroup'); // "القاعات والمناسبات"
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

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::HALLS);
    }
    public static function getNavigationLabel(): string
    {
        return trans('halls.halls.cluster');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.halls.label');

    }
    public static function getClusterBreadcrumb(): string
    {
        return trans('halls.halls.single');
    }

    public static function getLabel(): string
    {
        return trans('halls.halls.navigation');
    }

    public static function getHomeUrl(): ?string
    {
        return \App\Filament\Clusters\Hallsys\Pages\Halldiractorys::getUrl();
    }
}
