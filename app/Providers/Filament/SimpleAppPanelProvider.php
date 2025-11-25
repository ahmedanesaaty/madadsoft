<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Support\Enums\MaxWidth;

class SimpleAppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app')
            ->brandName('انتشار سوفت | Intishar Soft')
            ->brandLogo(asset('images/intisharsoft-logo.svg'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/intisharsoft-favicon.svg'))
            ->globalSearch(false)
            ->colors([
                'primary' => [
                    50 => '#fff7ed', 100 => '#ffedd5', 200 => '#fed7aa', 300 => '#fdba74',
                    400 => '#fb923c', 500 => '#f97316', 600 => '#ea580c', 700 => '#c2410c',
                    800 => '#9a3412', 900 => '#7c2d12', 950 => '#431407',
                ],
                'success' => '#059669',
                'warning' => '#d97706',
                'danger'  => '#dc2626',
            ])
            ->darkMode(true)
            ->theme(asset('css/madadsoft-theme.css'))
            ->viteTheme('resources/css/simple/theme.css')

            /* ============================
               🔥 خلفية مخصصة + إخفاء السويتشر
               + قائمة المستخدم + اسم المستخدم
               + صورة الكيان + صورة المستخدم
               ============================ */
            ->renderHook('panels::body.start', fn () => <<<HTML
<style>
/* 🎨 خلفية لوحة الـ APP */
body {
    background-image: url("/images/intisharsoftt.png");
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    background-attachment: fixed;
}

/* 🟧 إخفاء صورة الكيان (الدائرة اللي بجانب اسم الشركة في الأعلى) */
.fi-tenant-avatar,
.fi-topbar-item:has(.fi-tenant-avatar) {
    display: none !important;
}

/* 🟥 إخفاء صورة المستخدم (avatar) */
.fi-user-avatar,
.fi-topbar-item:has(.fi-user-avatar) {
    display: none !important;
}

/* 🔵 إخفاء اسم المستخدم النصي */
.fi-topbar .grid.justify-items-start.text-start span {
    display: none !important;
}

/* 🟩 إخفاء سويتشر الكيان بالكامل */
[data-turbo-frame="tenant-switcher"],
.fi-tenant-switcher,
span.fi-tenant-label,
.fi-topbar-item.fi-tenant-switcher,
.fi-topbar-item-group:has(.fi-tenant-switcher),
.fi-dropdown:has([data-turbo-frame="tenant-switcher"]) {
    display: none !important;
}

/* 🔸 إخفاء قائمة المستخدم (User Menu) بالكامل */
.fi-user-menu,
.fi-dropdown:has(.fi-user-menu),
.fi-topbar-item:has(.fi-user-menu),
[data-turbo-frame="user-menu"] {
    display: none !important;
}
</style>
HTML)

            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters')
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\\Filament\\App\\Resources')
            ->discoverResources(in: app_path('Filament/App/Resources/Licensing'), for: 'App\\Filament\\App\\Resources\\Licensing')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\\Filament\\App\\Pages')

            ->resources([
                \App\Filament\App\Resources\ModuleRequestResource::class,
            ])
            ->pages([
                \App\Filament\App\Pages\SystemSelector::class,
                \App\Filament\App\Pages\LicensedDashboard::class,
            ])

            ->homeUrl(function () {
                $tenant = filament()->getTenant();

                if (! $tenant) {
                    return '/app';
                }

                if ($tenant->activeModules()->count() === 0) {
                    return \App\Filament\App\Pages\SystemSelector::getUrl();
                }

                return \App\Filament\App\Pages\LicensedDashboard::getUrl();
            })

            ->font('Noto Kufi Arabic')

            ->plugin(
                \App\Filament\Plugins\FilamentAccountsPlugin::make()
                    ->useRole()
                    ->useLoginBy()
                    ->canLogin()
                    ->canBlocked()
                    ->useTeams()
            )

            ->plugin(
                \App\Filament\Plugins\FilamentSaasPanelPlugin::make()
                    ->allowTenants()
                    ->checkAccountStatusInLogin()
                    ->editProfile()
                    ->editPassword()
                    ->browserSessionManager()
                    ->editProfileMenu()
                    ->registration()
                    ->useOTPActivation()
            )

            ->tenant(\App\Models\Accounts\Entity::class, slugAttribute: 'id')
            ->tenantRoutePrefix('')

            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->authGuard('accounts')

            ->userMenuItems([])

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
            ])

            ->maxContentWidth(MaxWidth::Full)
            ->topNavigation()
            ->authMiddleware([Authenticate::class]);
    }
}
