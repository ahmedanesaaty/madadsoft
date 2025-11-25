<?php

namespace App\Filament\App\Pages;

use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Filament\Actions\Action;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
        if (! $tenant) {
            return false;
        }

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

    public function doLogout()
    {
        Auth::guard('accounts')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('company_settings')
                ->label('إعداد الشركة')
                ->icon('heroicon-o-building-office')
                ->color('primary')
                ->modalHeading('إعدادات الشركة')
                ->modalWidth('md')
                ->form(function () {
                    $tenant = filament()->getTenant();

                    return [
                        FileUpload::make('logo')
                            ->label('شعار الشركة')
                            ->image()
                            ->disk('public')
                            ->directory("tenants/{$tenant->id}/logo")
                            ->imagePreviewHeight(90)
                            ->maxSize(2048)
                            ->nullable()
                            ->default($tenant->logo),

                        TextInput::make('name')
                            ->label('اسم الشركة')
                            ->required()
                            ->default($tenant->name)
                            ->maxLength(150),
                    ];
                })
                ->action(function (array $data) {
                    $tenant = filament()->getTenant();

                    // الاسم
                    $tenant->name = $data['name'] ?? $tenant->name;

                    // الشعار الجديد (إن وُجد)
                    if (! empty($data['logo'])) {
                        // توحيد شكل المسار
                        $path = str_replace('\\', '/', $data['logo']);
                        $path = ltrim($path, '/');
                        // إزالة public/storage من البداية لو موجودة
                        $path = preg_replace('#^(public/)?storage/#', '', $path);

                        // نخزن فقط الجزء مثل: tenants/2/logo/xxx.ico
                        $tenant->logo = $path;
                    }

                    $tenant->save();
                    $tenant->refresh();

                    Notification::make()
                        ->title('تم الحفظ')
                        ->body('تم تحديث بيانات الشركة بنجاح')
                        ->success()
                        ->send();

                    // إعادة رسم الصفحة عشان يظهر الشعار فورًا
                    $this->dispatch('$refresh');
                }),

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
                    $new = app()->getLocale() === 'ar' ? 'en' : 'ar';

                    return redirect()->route('lang.switch', ['locale' => $new]);
                }),

            Action::make('change_password')
                ->label('تغيير كلمة المرور')
                ->icon('heroicon-o-lock-closed')
                ->color('gray')
                ->form($this->passwordForm(...))
                ->modalHeading('تغيير كلمة المرور')
                ->modalWidth('md')
                ->action(function (array $data) {
                    $user = Auth::user();

                    if (! Hash::check($data['current_password'], $user->password)) {
                        Notification::make()
                            ->title('خطأ في كلمة المرور')
                            ->body('كلمة المرور الحالية غير صحيحة')
                            ->danger()
                            ->send();

                        return;
                    }

                    $user->update([
                        'password' => Hash::make($data['password']),
                    ]);

                    Notification::make()
                        ->title('تم التحديث')
                        ->body('تم تغيير كلمة المرور بنجاح')
                        ->success()
                        ->send();

                    $this->passwordData = [];
                }),

            Action::make('logout')
                ->label('تسجيل الخروج')
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('تأكيد الخروج')
                ->modalDescription('هل تريد تسجيل الخروج من النظام؟')
                ->modalSubmitActionLabel('نعم، خروج')
                ->modalCancelActionLabel('إلغاء')
                ->action(fn () => $this->doLogout()),
        ];
    }

    /** عند الضغط على الدائرة (الصورة / الحروف) نفتـح مودال إعداد الشركة مباشرة */
    public function openCompanySettings(): void
    {
        $this->mountAction('company_settings');
    }

    public function getViewData(): array
    {
        $tenant = filament()->getTenant();

        if (! $tenant) {
            return [
                'modules'         => [],
                'pendingRequests' => 0,
                'entityName'      => '',
                'avatarImage'     => null,
                'avatarInitials'  => '',
                'avatarColor'     => '#888',
            ];
        }

        $activeModules = $tenant->activeModules()
            ->get()
            ->map(fn ($req) => [
                'name'           => $req->module->getLabel(),
                'description'    => $req->module->getDescription(),
                'icon'           => $req->module->getIcon(),
                'expires_at'     => $req->expires_at,
                'remaining_days' => $req->remaining_days,
            ]);

        // 🔥 منطق الـ Avatar: شعار إن وُجد، وإلا أول حرفين
        $avatarImage = null;
        $rawLogo = $tenant->logo ?? null;

        if (! empty($rawLogo)) {
            // توحيد المسار مهما كان شكله في الداتابيس
            $logo = str_replace('\\', '/', $rawLogo);
            $logo = ltrim($logo, '/');
            $logo = preg_replace('#^(public/)?storage/#', '', $logo);

            // النتيجة النهائية: /storage/tenants/2/logo/xxx.ico
            $avatarImage = asset('storage/' . $logo);
        }

        $name     = trim($tenant->name ?? '');
        $initials = mb_substr($name, 0, 2) ?: '??';

        $colors      = ['#fb923c', '#3b82f6', '#10b981', '#d97706', '#dc2626', '#6366f1'];
        $avatarColor = $colors[$tenant->id % count($colors)];

        return [
            'modules'         => $activeModules,
            'pendingRequests' => $tenant->pendingModules()->count(),
            'entityName'      => $tenant->name,
            'avatarImage'     => $avatarImage,
            'avatarInitials'  => $initials,
            'avatarColor'     => $avatarColor,
        ];
    }
}
