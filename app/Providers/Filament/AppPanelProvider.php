<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use App\Filament\App\Auth\Login as AppLogin;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app')
            ->brandName('انتشار سوفت | Intishar Soft')
            ->brandLogo(asset('images/intisharsoft-logo.svg'))
            ->brandLogoHeight('5rem')
            ->favicon(asset('images/intisharsoft-favicon.svg'))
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
                'success' => '#10b981',
                'warning' => '#f59e0b',
                'danger'  => '#ef4444',
                'gold'    => '#fbbf24',
            ])
            ->theme(asset('css/madadsoft-theme.css'))
            ->viteTheme('resources/css/simple/theme.css')

            // إظهار/إخفاء عناصر الواجهة
            ->globalSearch(false)      // إخفاء حقل البحث العام
            ->breadcrumbs(false)       // إخفاء المسار أعلى الصفحات
            ->maxContentWidth(MaxWidth::Full)
            ->topNavigation()
            ->databaseNotifications()
            ->unsavedChangesAlerts()

            // اكتشاف تلقائي (لا تنسخ الموارد يدويًا)
            ->discoverResources(
                in: app_path('Filament/App/Resources'),
                for: 'App\\Filament\\App\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/App/Pages'),
                for: 'App\\Filament\\App\\Pages'
            )
            ->discoverWidgets(
                in: app_path('Filament/App/Widgets'),
                for: 'App\\Filament\\App\\Widgets'
            )

            // إن أردت موارد/صفحات محددة إضافية
            ->resources([
                \App\Filament\Resources\UserResource::class,
                \App\Filament\App\Resources\RoleResource::class,
                \App\Filament\App\Resources\ModuleRequestResource::class,
            ])
            ->pages([
                \App\Filament\App\Pages\SystemSelector::class,
                \App\Filament\App\Pages\LicensedDashboard::class,
            ])

            // صفحة الدخول المخصصة
            ->login(AppLogin::class)

            // الصفحة الرئيسية (مع المستأجر إن وُجد)
            ->homeUrl(function () {
                $user = auth('accounts')->user();
                $tenant = filament()->getTenant();

                if (! $tenant && $user) {
                    $tenantId = $user->currentTeam->id ?? null;

                    if (! $tenantId && method_exists($user, 'teams')) {
                        $tenantId = $user->teams()->value('entity_id') ?? $user->teams()->value('id');
                    }

                    if ($tenantId) {
                        $entity = \App\Models\Accounts\Entity::find($tenantId);
                        if ($entity) {
                            return \App\Filament\App\Pages\LicensedDashboard::getUrl(tenant: $entity);
                        }
                    }
                }

                return \App\Filament\App\Pages\LicensedDashboard::getUrl();
            })

            // الإضافات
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
            ->plugin(FilamentShieldPlugin::make())

            // تعدد المستأجرين والحماية
            ->tenant(\App\Models\Accounts\Entity::class)
            ->authGuard('accounts')

            // Middlewares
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
            ->authMiddleware([Authenticate::class]);
    }
}
