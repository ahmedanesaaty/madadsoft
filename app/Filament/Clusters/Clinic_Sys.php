<?php

namespace App\Filament\Clusters;
use Filament\Clusters\Cluster;

class Clinic_Sys extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-heart';
    protected static ?string $navigationGroup = 'العيادات';
    protected static ?int $navigationSort = 7;
     public static function shouldRegisterNavigation(): bool
    {
        // في الأدمن: دائماً مرئي
        if (filament()->getCurrentPanel()->getId() === 'admin') {
            return true;
        }

        // في App: فقط إذا كان مرخص
        $tenant = filament()->getTenant();
        if (!$tenant) return false;

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::CLINICS);
    }
    public static function getNavigationLabel(): string
    {
        return trans('clinics.clinic.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('clinics.clinic.single');
    }
    public static function getClusterBreadcrumb(): string
    {
        return trans('clinics.clinic.label');
    }

    public static function getLabel(): string
    {
        return trans('halls.halls.navigation');
    }

    public static function getHomeUrl(): ?string
    {
        return \App\Filament\Clusters\Clinic_Sys\Pages\Overview::getUrl();
    }
}
