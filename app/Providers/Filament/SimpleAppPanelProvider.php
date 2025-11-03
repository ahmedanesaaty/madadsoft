<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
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
                    50 => '#fff7ed',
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
                'danger' => '#dc2626',
            ])
            ->darkMode(true)
            ->theme(asset('css/madadsoft-theme.css'))
            ->viteTheme('resources/css/simple/theme.css')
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
                if (!$tenant) {
                    return '/app';
                }
                
                // إذا لم يكن لديه أنظمة مرخصة، اذهب لصفحة اختيار النظام
                if ($tenant->activeModules()->count() === 0) {
                    return \App\Filament\App\Pages\SystemSelector::getUrl();
                }
                
                // إذا كان لديه أنظمة مرخصة، اذهب للداشبورد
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
                    ->editTeam()
                    ->deleteTeam()
                    ->useJetstreamTeamModel(true)
                    ->allowTenants()
                    ->checkAccountStatusInLogin()
                    ->APITokenManager()
                    ->editProfile()
                    ->editPassword()
                    ->browserSessionManager()
                    ->editProfileMenu()
                    ->registration()
                    ->useOTPActivation()
            )
            ->tenant(\App\Models\Accounts\Entity::class)
            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->authGuard('accounts')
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
            ->maxContentWidth(MaxWidth::Full)
            ->topNavigation()
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
