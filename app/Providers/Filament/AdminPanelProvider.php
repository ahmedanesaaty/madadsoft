<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Pages\AdminDashboard;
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
            // ✅ هذا هو الـ Panel الافتراضي (الأدمن)
            ->default()
            ->id('admin')
            ->path('admin')

            // ✅ حارس الأدمن
            ->authGuard('web')
            ->login()

            // ✅ أول ما يسجل الأدمن الدخول يفتح صفحة الرئيسية الجديدة بالكروت
            ->homeUrl(fn () => AdminDashboard::getUrl())

            ->brandName('انتشار سوفت | Intishar Soft')
            ->brandLogo(asset('images/intisharsoft-logo.svg'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/intisharsoft-favicon.svg'))

            // ✅ اكتشاف كل الموارد من مجلد Resources
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')

            // ✅ نحدد صفحات الأدمن يدويًا (الرئيسية فقط الآن)
            ->pages([
                AdminDashboard::class,
            ])

            // ✅ الجانب الأيسر (القائمة) مجموعة واحدة أنيقة حسب النص
            ->navigationGroups([
                NavigationGroup::make()->label('إدارة الطلبات الشركات'),
            ])

            // ✅ الموارد التي تظهر في القائمة تحت نفس المجموعة
            ->resources([
                \App\Filament\Resources\ModuleRequestAdminResource::class,
                \App\Filament\Resources\AccountAdminResource::class,
                \App\Filament\Resources\EntityDeviceLicenseResource::class,
                \App\Filament\Resources\ProviderResource::class,
            ])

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
