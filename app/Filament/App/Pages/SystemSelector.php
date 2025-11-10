<?php

namespace App\Filament\App\Pages;

use App\Enums\SystemModule;
use App\Models\ModuleRequest;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class SystemSelector extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';
    protected static string $view = 'filament.app.pages.system-selector';
    protected static ?string $title = 'حالة الترخيص';
    protected static ?string $navigationLabel = 'حالة الترخيص';
    protected static ?int $navigationSort = 2;

    public function getMaxContentWidth(): MaxWidth
    {
        return MaxWidth::Full;
    }

    /**
     * لا تظهر الصفحة في القائمة إلا إذا لم يكن لدى المستأجر أنظمة مفعلة
     */
    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        if (! $tenant) return false;

        return $tenant->activeModules()->count() === 0;
    }

    /**
     * أزرار أعلى الصفحة (لا علاقة لها بالترخيص نفسه)
     */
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

            Action::make('refresh_status')
                ->label('تحديث الحالة')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->action(fn () => redirect()->refresh()),

            Action::make('logout')
                ->label('تسجيل الخروج')
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('تأكيد الخروج')
                ->modalDescription('هل تود الخروج من النظام؟')
                ->modalSubmitActionLabel('نعم، تسجيل الخروج')
                ->modalCancelActionLabel('إلغاء')
                ->action(function () {
                    Auth::guard('accounts')->logout();
                    request()->session()->invalidate();
                    request()->session()->regenerateToken();
                    return redirect()->route('login');
                }),
        ];
    }

    /**
     * لا نعرض أي “اختيار نظام”.
     * فقط إن كانت هناك موافقة، نعرض زر الدخول للوحة المرخصة.
     */
    protected function getActions(): array
    {
        $tenant = filament()->getTenant();
        if (! $tenant) return [];

        $hasApproved = ModuleRequest::where('entity_id', $tenant->id)
            ->where('status', 'approved')
            ->exists();

        if ($hasApproved) {
            return [
                Action::make('go_licensed')
                    ->label('الدخول إلى النظام المرخّص')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->size('lg')
                    ->action(fn () => redirect(\App\Filament\App\Pages\LicensedDashboard::getUrl())),
            ];
        }

        // لا أزرار أخرى عند عدم الموافقة (مجرد انتظار).
        return [];
    }

    /**
     * نزوّد الـ Blade ببيانات “عرض فقط”: اسم المستأجر، النظام المطلوب، وحالته.
     * لا نعيد أي قائمة أنظمة متاحة كي لا تُعرض نهائيًا.
     */
    public function getViewData(): array
    {
        $tenant = filament()->getTenant();

        if (! $tenant) {
            return [
                'entityName'             => '',
                'selectedModuleLabel'    => null,
                'selectedModuleStatus'   => null,
                'statusText'             => '—',
                'pendingRequests'        => 0,
                'availableModules'       => [], // إخفاء كامل
            ];
        }

        // آخر طلب للمستأجر (المختار وقت إنشاء الحساب عادةً)
        $latest = ModuleRequest::where('entity_id', $tenant->id)
            ->latest('id')
            ->first();

        $selectedModuleLabel  = null;
        $selectedModuleStatus = null;
        $statusText           = 'لا يوجد أي طلب ترخيص بعد.';

        if ($latest) {
            $selectedModuleStatus = $latest->status;
            $selectedModuleLabel  = is_string($latest->module)
                ? (method_exists(SystemModule::class, 'from') ? SystemModule::from($latest->module)->getLabel() : (string) $latest->module)
                : (method_exists($latest->module, 'getLabel') ? $latest->module->getLabel() : (string) $latest->module);

            $statusText = match ($latest->status) {
                'pending'  => "⏳ طلبك ({$selectedModuleLabel}) قيد المراجعة — بانتظار موافقة الإدارة.",
                'approved' => "✅ تمت الموافقة على ({$selectedModuleLabel}) — يمكنك الدخول للنظام الآن.",
                'denied'   => "❌ تم رفض ({$selectedModuleLabel}) — راجع الإدارة.",
                default    => "حالة غير معروفة للطلب ({$selectedModuleLabel}).",
            };
        }

        $pendingCount = ModuleRequest::where('entity_id', $tenant->id)
            ->where('status', 'pending')
            ->count();

        return [
            'entityName'             => $tenant->name,
            'selectedModuleLabel'    => $selectedModuleLabel,
            'selectedModuleStatus'   => $selectedModuleStatus,
            'statusText'             => $statusText,
            'pendingRequests'        => $pendingCount,
            'availableModules'       => [], // مهم: لا نرجّع أي أنظمة متاحة
        ];
    }
}
