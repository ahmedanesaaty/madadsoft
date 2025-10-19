<?php

namespace App\Traits;

use App\Enums\SystemModule;

trait HasModuleLicensing
{
    protected static function getRequiredModule(): ?SystemModule
    {
        return null; // Override في كل مورد
    }

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        if (!$tenant) {
            return false;
        }

        $requiredModule = static::getRequiredModule();
        if (!$requiredModule) {
            return true; // إذا لم يكن هناك متطلب ترخيص
        }

        return $tenant->hasModuleAccess($requiredModule);
    }

    public static function canAccess(): bool
    {
        return static::shouldRegisterNavigation();
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return static::canAccess();
    }

    public static function canView($record): bool
    {
        return static::canAccess();
    }

    public static function canEdit($record): bool
    {
        return static::canAccess();
    }

    public static function canDelete($record): bool
    {
        return static::canAccess();
    }
}
