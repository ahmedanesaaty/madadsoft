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

            // صفحة الدخول الافتراضية
            ->login()

            // تحويل الهوم مباشرة إلى "إدارة الطلبات"
            ->homeUrl(fn () => \App\Filament\Resources\ModuleRequestAdminResource::getUrl())

            ->brandName('انتشار سوفت | Intishar Soft')
            ->brandLogo(asset('images/intisharsoft-logo.svg'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/intisharsoft-favicon.svg'))

            // ✅ فعل الاكتشاف تلقائياً لكل الموارد والصفحات والكلاسترز
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverClusters(in:  app_path('Filament/Clusters'),  for: 'App\\Filament\\Clusters')
            ->discoverPages(in:      app_path('Filament/Pages'),     for: 'App\\Filament\\Pages')

            // يمكنك ترتيب مجموعات التنقل (اختياري) حسب اللي تحب يطلع في القائمة اليسرى
            ->navigationGroups([
                NavigationGroup::make()->label('إدارة الطلبات'),
                NavigationGroup::make()->label('المخازن'),
                NavigationGroup::make()->label('العيادات'),
                NavigationGroup::make()->label('القاعات'),
                NavigationGroup::make()->label('دكتوري'),
                NavigationGroup::make()->label('السفـرات'), // أو أي مسمى عندك
                NavigationGroup::make()->label('إعدادات'),  // اختياري
            ])

            // ممكن تضيف موارد يدوية إضافية (خارج مجلد Resources) لو عندك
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
