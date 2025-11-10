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
    /********************** Helpers آمنة **********************/
    /** يرجّع اسم كلاس من الكونفق إن وُجد وكان class_exists، وإلا null */
    private static function cfg(?string $key): ?string
    {
        if (! $key) return null;
        $v = config($key);
        return (is_string($v) && class_exists($v)) ? $v : null;
    }

    /** يرشّح العناصر إلى أسماء كلاسات صحيحة فقط */
    private static function filterClasses(array $items): array
    {
        return array_values(array_filter($items, static fn ($c) => is_string($c) && class_exists($c)));
    }
    /*********************************************************/

    public function register(Panel $panel): void
    {
        $pages = [];

        // Jetstream models
        Jetstream::useUserModel(Account::class);
        Jetstream::useTeamModel(Entity::class);
        Features::hasTeamFeatures();

        if ($this->allowTenants) {
            // اختيار موديل الفريق
            $teamModel = $this->useJetstreamTeamModel ? Jetstream::teamModel() : Team::class;

            $panel
                ->tenant($teamModel, $this->teamSlug)
                ->tenantRoutePrefix('org');

            // صفحة إنشاء الفريق (إن عُرفت في الكونفق)
            $teamCreate = self::cfg('filament-saas-panel.pages.teams.create');
            if ($teamCreate) {
                $panel->tenantRegistration($teamCreate);
                $pages[] = $teamCreate;
            }
        }

        $menuItems = [];

        if ($this->editProfile) {
            // صفحة تعديل البروفايل (إن عُرفت)
            $profileEdit = self::cfg('filament-saas-panel.pages.profile.edit');
            if ($profileEdit) {
                $pages[] = $profileEdit;
            }

            if ($this->editProfileMenu) {
                if ($this->allowTenants) {
                    $panel->userMenuItems([
                        'profile' => MenuItem::make()
                            ->label(fn (): string => auth('accounts')->user()?->name)
                            ->icon('heroicon-s-user')
                            // لو ما في كلاس صالح نرجّع "#"
                            ->url(fn (): string => filament()->getTenant() && $profileEdit ? $profileEdit::getUrl() : '#'),
                    ]);
                } else {
                    $panel->userMenuItems([
                        'profile' => MenuItem::make()
                            ->label(fn (): string => auth('accounts')->user()?->name)
                            ->icon('heroicon-s-user')
                            ->url(fn (): string => $profileEdit ? $profileEdit::getUrl() : '#'),
                    ]);
                }
            }
        }

        if ($this->APITokenManager) {
            // هذه صفحة كلاس مباشر
            $pages[] = ApiTokens::class;

            if ($this->editProfileMenu) {
                $menuItems[] = MenuItem::make()
                    ->label(fn (): string => ApiTokens::getNavigationLabel())
                    ->icon('heroicon-s-lock-closed')
                    ->url(fn (): string => ApiTokens::getUrl());
            }
        }

        if ($this->editTeam) {
            $teamEdit = self::cfg('filament-saas-panel.pages.teams.edit');
            if ($teamEdit) {
                // تجنّب تمرير null
                $panel->livewireComponents([$teamEdit]);
                $panel->tenantProfile($teamEdit);
            }
        }

        if ($this->checkAccountStatusInLogin) {
            $loginPage = self::cfg('filament-saas-panel.pages.auth.login');
            if ($loginPage) {
                $panel->login($loginPage);
            }
        }

        if ($this->registration) {
            $registerNoOtp = self::cfg('filament-saas-panel.pages.auth.register-without-otp');
            if ($registerNoOtp) {
                $panel->registration($registerNoOtp);
            }
        }

        if ($this->useOTPActivation) {
            $registerOtp = self::cfg('filament-saas-panel.pages.auth.register');
            if ($registerOtp) {
                // سيغطي على السابق إن وُجد، نفس منطقك السابق
                $panel->registration($registerOtp);
            }
        }

        // تطبيق عناصر القائمة الخاصّة بالتينانت
        $panel->tenantMenuItems($menuItems)
            ->authGuard($this->authGuard);

        // صفحات آمنة فقط (لا null)
        $pages = self::filterClasses($pages);
        if (! empty($pages)) {
            $panel->pages($pages);
        }
    }

    public static function make(): FilamentSaasPanelPlugin
    {
        return new FilamentSaasPanelPlugin;
    }
}
