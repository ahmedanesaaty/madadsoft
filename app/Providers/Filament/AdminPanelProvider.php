<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')

            ->authGuard('web') // ✅ مهم: حارس الأدمن
            ->login()

            ->homeUrl(fn () => \App\Filament\Resources\ModuleRequestAdminResource::getUrl())

            ->brandName('انتشار سوفت | Intishar Soft')
            ->brandLogo(asset('images/intisharsoft-logo.svg'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/intisharsoft-favicon.svg'))

            // ✅ اكتشاف الموارد فقط
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')

            // ⛔️ لا تكتشف Clusters تلقائيًا
            // ->discoverClusters(in:  app_path('Filament/Clusters'),  for: 'App\\Filament\\Clusters')

            ->discoverPages(in:      app_path('Filament/Pages'),     for: 'App\\Filament\\Pages')

            ->navigationGroups([
                NavigationGroup::make()->label('إدارة الطلبات'),
                NavigationGroup::make()->label('المخازن'),
                NavigationGroup::make()->label('العيادات'),
                NavigationGroup::make()->label('القاعات'),
                NavigationGroup::make()->label('دكتوري'),
                NavigationGroup::make()->label('السفـرات'),
                NavigationGroup::make()->label('إعدادات'),
            ])

            // ✅ موارد محددة
            ->resources([
                \App\Filament\Resources\ModuleRequestAdminResource::class,
            ])

            ->pages([])

            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])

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

            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}