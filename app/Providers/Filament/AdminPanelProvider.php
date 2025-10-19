<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use BezhanSalleh\FilamentShield\FilamentShieldPlugin; // ← تسجيل Shield

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('انتشار سوفت | Intishar Soft')
            ->brandLogo(asset('images/intisharsoft-logo.svg'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/intisharsoft-favicon.svg'))
            ->colors([
                'primary' => [
                    50  => '#fff7ed',
                    100 => '#ffedd5',
                    200 => '#fed7aa',
                    300 => '#fdba74',
                    400 => '#fb923c',
                    500 => '#f97316',
                    600 => '#ea580c',
                    700 => '#c2410c',
                    800 => '#9a3412',
                    900 => '#7c2d12',
                    950 => '#431407',
                ],
                'success' => '#059669',
                'warning' => '#d97706',
                'danger'  => '#dc2626',
            ])
            ->darkMode(false)
            ->theme(asset('css/madadsoft-theme.css'))
            ->viteTheme('resources/css/simple/theme.css')

            // اكتشاف الموارد والصفحات والويدجتس
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverClusters(in: app_path('Filament/Clusters'),  for: 'App\\Filament\\Clusters')
            ->discoverPages(in:     app_path('Filament/Pages'),     for: 'App\\Filament\\Pages')

            // موارد إضافية
            ->resources([
                \App\Filament\Resources\ModuleRequestAdminResource::class,
            ])

            ->pages([
                // أضف صفحاتك المخصصة هنا إن لزم
            ])

            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])

            // 🔐 تسجيل بلجن Shield لهذه اللوحة (معلق مؤقتاً لحل مشكلة 403)
            // ->plugins([
            //     FilamentShieldPlugin::make(),
            // ])

            // ميدلوير
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            // ميدلوير المصادقة
            ->authMiddleware([
                Authenticate::class,
            ])
            
            // استخدام guard accounts بدلاً من web
            ->authGuard('accounts');
    }
}