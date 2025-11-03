<?php

namespace App\Filament\App\Pages;

use App\Enums\SystemModule;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Filament\Actions\Action;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;

class LicensedDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.app.pages.licensed-dashboard';
    protected static ?string $title = 'الرئيسية';
    protected static ?string $navigationLabel = 'الرئيسية';
    protected static ?int $navigationSort = 3;

    public ?array $passwordData = [];

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        if (! $tenant) return false;

        // إظهار هذه الصفحة فقط إذا كان لديه أنظمة مرخصة
        return $tenant->activeModules()->count() > 0;
    }

    public function getMaxContentWidth(): MaxWidth
    {
        return MaxWidth::Full;
    }

    public function passwordForm(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('current_password')
                    ->label('كلمة المرور الحالية')
                    ->password()
                    ->required(),

                TextInput::make('password')
                    ->label('كلمة المرور الجديدة')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->same('password_confirmation'),

                TextInput::make('password_confirmation')
                    ->label('تأكيد كلمة المرور الجديدة')
                    ->password()
                    ->required(),
            ])
            ->statePath('passwordData');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('theme_toggle')
                ->label('تغيير الثيم')
                ->icon('heroicon-o-sun')
                ->color('warning')
                ->action(fn () => $this->dispatch('toggle-theme')),

            Action::make('language')
                ->label(app()->getLocale() === 'ar' ? 'English' : 'العربية')
                ->icon('heroicon-o-language')
                ->color('info')
                ->action(function () {
                    $newLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
                    return redirect()->route('lang.switch', ['locale' => $newLocale]);
                }),

            Action::make('change_password')
                ->label('تغيير كلمة المرور')
                ->icon('heroicon-o-lock-closed')
                ->color('gray')
                ->form($this->passwordForm(...))
                ->modalHeading('تغيير كلمة المرور')
                ->modalWidth('md')
                ->action(function (array $data): void {
                    $user = Auth::user();
                    
                    if (!Hash::check($data['current_password'], $user->password)) {
                        Notification::make()
                            ->title('خطأ في كلمة المرور')
                            ->body('كلمة المرور الحالية غير صحيحة')
                            ->danger()
                            ->send();
                        return;
                    }

                    $user->update(['password' => Hash::make($data['password'])]);

                    Notification::make()
                        ->title('تم التحديث بنجاح')
                        ->body('تم تغيير كلمة المرور بنجاح')
                        ->success()
                        ->send();

                    $this->passwordData = [];
                }),

            // 👇 زر خروج واحد فقط + تأكيد
            Action::make('logout')
                ->label('تسجيل الخروج')
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('تأكيد الخروج')
                ->modalDescription('هل تود الخروج من النظام فقط؟')
                ->modalSubmitActionLabel('نعم، تسجيل الخروج')
                ->modalCancelActionLabel('إلغاء')
                ->action(function () {
                    Auth::guard('accounts')->logout();
                    request()->session()->invalidate();
                    request()->session()->regenerateToken();
                    return redirect()->route('login'); // أو redirect('/');
                }),
        ];
    }

    public function getViewData(): array
    {
        $tenant = filament()->getTenant();

        if (! $tenant) {
            return ['modules' => [], 'pendingRequests' => 0, 'entityName' => ''];
        }

        $activeModules = $tenant->activeModules()
            ->get()
            ->map(function ($moduleRequest) {
                $module = is_string($moduleRequest->module)
                    ? SystemModule::from($moduleRequest->module)
                    : $moduleRequest->module;

                return [
                    'name'           => $module->getLabel(),
                    'description'    => $module->getDescription(),
                    'icon'           => $module->getIcon(),
                    'expires_at'     => $moduleRequest->expires_at,
                    'remaining_days' => $moduleRequest->remaining_days,
                ];
            });

        $pendingRequests = $tenant->pendingModules()->count();

        return [
            'modules'         => $activeModules,
            'pendingRequests' => $pendingRequests,
            'entityName'      => $tenant->name,
        ];
    }
}
