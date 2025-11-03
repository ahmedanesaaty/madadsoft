<?php

namespace App\Filament\Clusters;
use Filament\Clusters\Cluster;

class CustomerSWalletClstr extends Cluster
{

    public static function shouldRegisterNavigation(): bool
    {
        // في الأدمن: دائماً مرئي
        if (filament()->getCurrentPanel()->getId() === 'admin') {
            return true;
        }

        // في App: فقط إذا كان مرخص
        $tenant = filament()->getTenant();
        if (!$tenant) return false;

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::WALLET);
    }
    // protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?int $navigationSort = 5;
    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    public static function getNavigationLabel(): string
    {
        return trans('customerWallet.wallet.cluster');
    }

    public static function getPluralLabel(): string
    {
        return trans('customerWallet.wallet.label');

    }
    public static function getClusterBreadcrumb(): string
    {
        return trans('customerWallet.wallet.cluster');
    }

    public static function getLabel(): string
    {
        return trans('customerWallet.wallet.single');
    }
}
