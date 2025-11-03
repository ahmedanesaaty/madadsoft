<?php

namespace App\Filament\App\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static string $view = 'filament.app.pages.dashboard';

    public static function shouldRegisterNavigation(): bool
    {
        return false; // مخفي - نستخدم LicensedDashboard بدلاً منه
    }

    public static function getNavigationLabel(): string
    {
        return 'لوحة التحكم';
    }

    public function getTitle(): string
    {
        return 'لوحة التحكم الرئيسية';
    }

    public static function getNavigationGroup(): ?string
    {
        return null;
    }

    protected static ?int $navigationSort = 1;
}
