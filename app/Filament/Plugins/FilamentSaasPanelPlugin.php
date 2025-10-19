<?php
namespace App\Filament\Plugins;
use TomatoPHP\FilamentSaasPanel\FilamentSaasPanelPlugin as BaseFilamentSaasPanelPlugin;
use Filament\Navigation\MenuItem;
use Filament\Panel;
use Laravel\Jetstream\Jetstream;
use Laravel\Jetstream\Features;
use TomatoPHP\FilamentSaasPanel\Filament\Pages\ApiTokens;
use TomatoPHP\FilamentSaasPanel\Models\Team;
use App\Models\Accounts\Entity;
use App\Models\Account;
class FilamentSaasPanelPlugin extends BaseFilamentSaasPanelPlugin
{


    public function register(Panel $panel): void
    {
        $pages = [];
        Jetstream::useUserModel(Account::class);
        Jetstream::useTeamModel(Entity::class);
        Features::hasTeamFeatures();
// dd(Jetstream::teamModel());

        if ($this->allowTenants) {
            $panel
                ->tenant($this->useJetstreamTeamModel ? Jetstream::teamModel() : Team::class, $this->teamSlug)
                ->tenantRoutePrefix('org')
                ->tenantRegistration(config('filament-saas-panel.pages.teams.create'));

            $pages[] = config('filament-saas-panel.pages.teams.create');
        }

        $menuItems = [];

        if ($this->editProfile) {
            $pages[] = config('filament-saas-panel.pages.profile.edit');

            if ($this->editProfileMenu) {
                if ($this->allowTenants) {
                    $panel->userMenuItems([
                        'profile' => MenuItem::make()
                            ->label(fn (): string => auth('accounts')->user()?->name)
                            ->icon('heroicon-s-user')
                            ->url(fn (): string => filament()->getTenant() ? config('filament-saas-panel.pages.profile.edit')::getUrl() : '#'),
                    ]);
                } else {
                    $panel->userMenuItems([
                        'profile' => MenuItem::make()
                            ->label(fn (): string => auth('accounts')->user()?->name)
                            ->icon('heroicon-s-user')
                            ->url(fn (): string => config('filament-saas-panel.pages.profile.edit')::getUrl()),
                    ]);
                }

            }
        }

        if ($this->APITokenManager) {
            $pages[] = ApiTokens::class;

            if ($this->editProfileMenu) {
                $menuItems[] = MenuItem::make()
                    ->label(fn (): string => ApiTokens::getNavigationLabel())
                    ->icon('heroicon-s-lock-closed')
                    ->url(fn (): string => ApiTokens::getUrl());
            }
        }

        if ($this->editTeam) {
            $panel->livewireComponents([
                config('filament-saas-panel.pages.teams.edit'),
            ]);
            $panel->tenantProfile(config('filament-saas-panel.pages.teams.edit'));
        }

        if ($this->checkAccountStatusInLogin) {
            $panel->login(config('filament-saas-panel.pages.auth.login'));
        }

        if ($this->registration) {
            $panel->registration(config('filament-saas-panel.pages.auth.register-without-otp'));
        }

        if ($this->useOTPActivation) {
            $panel->registration(config('filament-saas-panel.pages.auth.register'));
        }

        $panel->tenantMenuItems($menuItems)
            ->authGuard($this->authGuard)
            ->pages($pages);

    }

//     public function boot(Panel $panel): void {

       
// dd('boot');
//     }
    public static function make(): FilamentSaasPanelPlugin
    {
        return new FilamentSaasPanelPlugin;
    }
}
?>