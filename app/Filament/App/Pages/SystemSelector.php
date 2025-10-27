<?php

namespace App\Filament\App\Pages;

use App\Enums\SystemModule;
use App\Models\ModuleRequest;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class SystemSelector extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';
    protected static string $view = 'filament.app.pages.system-selector';
    protected static ?string $title = 'اختيار النظام';
    protected static ?string $navigationLabel = 'اختيار النظام';
    protected static ?int $navigationSort = 2;

    public function getMaxContentWidth(): MaxWidth
    {
        return MaxWidth::Full;
    }

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        if (! $tenant) return false;

        return $tenant->activeModules()->count() === 0;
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

            // ✅ تسجيل الخروج بدون راوت GET (لا 405)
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
                    return redirect()->route('login'); // أو redirect('/');
                }),
        ];
    }

    protected function getActions(): array
    {
        $tenant = filament()->getTenant();
        if (! $tenant) return [];

        $requestedModules = ModuleRequest::where('entity_id', $tenant->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('module')
            ->toArray();

        $availableModules = collect(SystemModule::cases())
            ->filter(fn ($module) => ! in_array($module->value, $requestedModules));

        $actions = [];

        // زر دخول اللوحة المرخّصة مباشرة
        $actions[] = Action::make('go_licensed')
            ->label('الدخول إلى النظام المرخّص')
            ->icon('heroicon-o-check-badge')
            ->color('success')
            ->size('lg')
            ->action(fn () => redirect(\App\Filament\App\Pages\LicensedDashboard::getUrl()));

        // زر إدارة الطلبات
        $actions[] = Action::make('manage_requests')
            ->label('إدارة طلبات الترخيص')
            ->icon('heroicon-o-clipboard-document-list')
            ->color('info')
            ->size('lg')
            ->action(fn () => redirect(\App\Filament\App\Resources\ModuleRequestResource::getUrl()));

        // أزرار طلب تراخيص للأنظمة المتاحة
        foreach ($availableModules as $module) {
            $actions[] = Action::make('request_' . $module->value)
                ->label($module->getLabel())
                ->icon($module->getIcon())
                ->color('primary')
                ->size('lg')
                ->form([
                    Textarea::make('reason')
                        ->label('سبب الطلب')
                        ->placeholder('اذكر سبب حاجتك لهذا النظام...')
                        ->rows(4)
                        ->required()
                        ->maxLength(1000),
                ])
                ->modalHeading('طلب ترخيص ' . $module->getLabel())
                ->modalDescription($module->getDescription())
                ->modalSubmitActionLabel('إرسال الطلب')
                ->modalWidth('md')
                ->action(function (array $data) use ($module, $tenant) {
                    ModuleRequest::create([
                        'entity_id' => $tenant->id,
                        'module'    => $module->value,
                        'reason'    => $data['reason'],
                        'status'    => 'pending',
                    ]);

                    Notification::make()
                        ->title('تم إرسال طلبك بنجاح')
                        ->body('سيتم مراجعة طلبك وإشعارك بالنتيجة.')
                        ->success()
                        ->send();

                    return redirect()->refresh();
                });
        }

        return $actions;
    }

    public function getViewData(): array
    {
        $tenant = filament()->getTenant();

        if (! $tenant) {
            return [
                'availableModules' => [],
                'pendingRequests'  => 0,
                'entityName'       => '',
            ];
        }

        $requestedModules = ModuleRequest::where('entity_id', $tenant->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('module')
            ->toArray();

        $availableModules = collect(SystemModule::cases())
            ->filter(fn ($module) => ! in_array($module->value, $requestedModules))
            ->map(fn ($module) => [
                'value'       => $module->value,
                'label'       => $module->getLabel(),
                'description' => $module->getDescription(),
                'icon'        => $module->getIcon(),
            ]);

        $pendingRequests = ModuleRequest::where('entity_id', $tenant->id)
            ->where('status', 'pending')
            ->count();

        return [
            'availableModules' => $availableModules,
            'pendingRequests'  => $pendingRequests,
            'entityName'       => $tenant->name,
        ];
    }
}
