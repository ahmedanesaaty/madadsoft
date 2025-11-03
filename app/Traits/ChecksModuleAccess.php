<?php

namespace App\Traits;

use App\Enums\SystemModule;

trait ChecksModuleAccess
{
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
        $tenant = filament()->getTenant();
        if (!$tenant) {
            return false;
        }

        $requiredModule = static::getRequiredModule();
        if (!$requiredModule) {
            return true;
        }

        return $tenant->hasModuleAccess($requiredModule);
    }

    /**
     * Override this method in each resource to specify required module
     */
    protected static function getRequiredModule(): ?SystemModule
    {
        return null;
    }
}
