<?php

namespace App\Filament\App\Resources;

use App\Enums\SystemModule;
use App\Filament\App\Resources\ModuleRequestResource\Pages;
use App\Models\ModuleRequest;
use Carbon\Carbon;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

class ModuleRequestResource extends Resource
{
    protected static ?string $model = ModuleRequest::class;

    protected static ?string $navigationGroup = '🔑 الترخيص • 👥 إدارة الموظفين • ';
    protected static ?string $navigationLabel = 'طلبات الترخيص';
    protected static ?int    $navigationSort  = 2;
    protected static ?string $navigationIcon  = 'heroicon-o-document-plus';

    protected static ?string $modelLabel       = 'طلب نظام';
    protected static ?string $pluralModelLabel = 'طلبات الأنظمة';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    /** صف واحد فقط لعرض الكروت وتجنب مشاكل ORDER BY مع SQL Server */
    public static function getEloquentQuery(): Builder
    {
        $tenantId = optional(filament()->getTenant())->id ?? 0;

        return ModuleRequest::query()
            ->where('entity_id', $tenantId)
            ->select('id')
            ->orderBy('id', 'asc')
            ->limit(1);
    }

    public static function getNavigationBadge(): ?string
    {
        $tenant = filament()->getTenant();
        if (!$tenant) return null;

        $cacheKey = 'nav_badge:module_requests:tenant:' . $tenant->id . ':pending_count';
        $count = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($tenant) {
            return ModuleRequest::where('entity_id', $tenant->id)
                ->where('status', 'pending')
                ->count();
        });

        return (string) $count;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]); // لا فورم نهائيًا
    }

    /** شبكة كروت 3×N؛ الكرت المفعّل مميز */
    private static function renderCards(): HtmlString
    {
        $tenant = filament()->getTenant();
        if (!$tenant) {
            return new HtmlString('<div class="p-6 text-center text-sm text-gray-500 dark:text-gray-400">لا يوجد مستأجر نشط.</div>');
        }

        // آخر حالة لكل نظام
        $latestByModule = ModuleRequest::query()
            ->where('entity_id', $tenant->id)
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('module')
            ->map->first();

        // “حوالات الواتساب” أولاً
        $modules = collect(SystemModule::cases())
            ->sortBy(fn ($m) => strtolower($m->name) === 'whatsapp_transfers' ? 0 : 1)
            ->values();

        // 3 أعمدة ثابتة جنب بعض
        $cards = '<div class="grid grid-cols-3 gap-6 items-stretch">';

        foreach ($modules as $m) {
            $value    = $m->value;
            $label    = method_exists($m, 'getLabel') ? $m->getLabel() : (string) $m->value;
            $descText = method_exists($m, 'getDescription') ? $m->getDescription() : '';
            $descHtml = e($descText);

            $latest = $latestByModule->get($value);
            $status = $latest->status ?? 'none';

            $statusLabel = match($status) {
                'pending'  => 'قيد المراجعة',
                'approved' => 'مفعّل',
                'denied'   => 'مرفوض',
                default    => 'غير مضاف',
            };

            // تمييز لوني قوي للكرت حسب الحالة — المفعّل مميز أكثر
            $cardAccent = match($status) {
                'approved' => 'border-emerald-400/40 ring-1 ring-emerald-400/30 bg-gradient-to-br from-emerald-500/10 to-emerald-500/5 shadow-lg shadow-emerald-500/10',
                'pending'  => 'border-amber-400/30  ring-1 ring-amber-400/20  bg-amber-500/[.06]',
                'denied'   => 'border-rose-400/30   ring-1 ring-rose-400/15   bg-rose-500/[.04]',
                default    => 'border-gray-200/20   dark:border-white/10      bg-white/50 dark:bg-white/5',
            };

            $statusClass = match($status) {
                'pending'  => 'bg-amber-500/15  text-amber-600  dark:text-amber-400',
                'approved' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
                'denied'   => 'bg-rose-500/15   text-rose-600   dark:text-rose-400',
                default    => 'bg-gray-500/10   text-gray-600   dark:text-gray-300',
            };

            // تاريخ الانتهاء والمدة
            $expiryLine = '';
            if ($status === 'approved' && !empty($latest->expires_at)) {
                $exp = $latest->expires_at instanceof Carbon ? $latest->expires_at : Carbon::parse($latest->expires_at);
                $remaining = max(0, now()->diffInDays($exp, false));
                $expiryLine = '<div class="mt-2 text-xs text-gray-600 dark:text-gray-300">
                    <span class="inline-flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10m-12 8h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z"/></svg>
                        ينتهي في: ' . e($exp->format('Y-m-d')) . '
                    </span>
                    <span class="ms-3 inline-flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                        متبقّي: ' . e((string)$remaining) . ' يوم
                    </span>
                </div>';
            }

            // زر تفاعلي
            if ($status === 'none' || $status === 'denied') {
                $btnClass = 'fi-btn fi-color-primary fi-btn-size-md';
                $btnBody  = '<svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg><span>إضافة</span>';
                $btnAttrs = 'type="button" wire:click="mountTableAction(\'req_module\', { module: \'' . e($value) . '\' })"';
            } elseif ($status === 'pending') {
                $btnClass = 'fi-btn fi-color-warning fi-btn-size-md opacity-90 cursor-not-allowed';
                $btnBody  = '<svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg><span>قيد المراجعة</span>';
                $btnAttrs = 'type="button" disabled';
            } else { // approved
                $btnClass = 'fi-btn fi-color-success fi-btn-size-md opacity-90 cursor-default';
                $btnBody  = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg><span>مفعّل</span>';
                $btnAttrs = 'type="button" disabled';
            }

            // أيقونة
            $icon = '<div class="h-10 w-10 rounded-xl bg-primary-500/10 text-primary-600 dark:text-primary-400 flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18"/>
                </svg>
            </div>';

            // الكرت (المفعّل مميز عبر $cardAccent)
            $cards .= <<<HTML
<div class="group relative rounded-2xl border p-5 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 ring-1 ring-transparent {$cardAccent}">
  <div class="absolute inset-0 rounded-2xl pointer-events-none before:absolute before:inset-0 before:rounded-2xl before:bg-gradient-to-r before:from-primary-500/0 before:via-primary-500/10 before:to-transparent before:opacity-0 before:transition-opacity before:duration-300 group-hover:before:opacity-100"></div>

  <div class="flex items-start justify-between gap-3">
    <div class="flex items-center gap-3">
      {$icon}
      <div class="text-base font-semibold tracking-tight">{$label}</div>
    </div>
    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$statusClass}">{$statusLabel}</span>
  </div>

  <div class="mt-2 text-xs text-gray-600 dark:text-gray-400 min-h-10 leading-6">{$descHtml}</div>
  {$expiryLine}

  <div class="mt-5 flex justify-end">
    <button {$btnAttrs}
      class="{$btnClass} inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium focus:outline-none focus-visible:ring-2 transition-transform duration-300 active:scale-[0.98]">
      {$btnBody}
    </button>
  </div>
</div>
HTML;
        }

        $cards .= '</div>';
        return new HtmlString($cards);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->paginated(false)
            ->striped(false)

            ->columns([
                TextColumn::make('cards')
                    ->label('')
                    ->html()
                    ->state(fn () => static::renderCards()),
            ])

            ->actions([])
            ->bulkActions([])

            // أكشن خفي يُستدعى من زر الكرت
            ->headerActions([
                Tables\Actions\Action::make('req_module')
                    ->label('إضافة نظام')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->hidden()
                    ->action(function (Tables\Actions\Action $action) {
                        $tenant = filament()->getTenant();
                        $args   = $action->getArguments() ?? [];
                        $module = $args['module'] ?? null;

                        if (!$tenant || !is_string($module) || $module === '') {
                            return;
                        }

                        $exists = ModuleRequest::where('entity_id', $tenant->id)
                            ->where('module', $module)
                            ->whereIn('status', ['pending', 'approved'])
                            ->exists();

                        if (!$exists) {
                            ModuleRequest::create([
                                'entity_id' => $tenant->id,
                                'module'    => $module,
                                'status'    => 'pending',
                            ]);
                        }

                        Notification::make()
                            ->title('تم إرسال الطلب')
                            ->body('سيتم مراجعته من قبل الإدارة.')
                            ->success()
                            ->send();

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');
                    }),
            ])

            // عند عدم وجود سجل، نعرض نفس الكروت
            ->emptyStateHeading('')
            ->emptyStateDescription(fn () => static::renderCards());
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListModuleRequests::route('/'),
            'create' => Pages\CreateModuleRequest::route('/create'),
            'view'   => Pages\ViewModuleRequest::route('/{record}'),
            'edit'   => Pages\EditModuleRequest::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // الإضافة عبر الكروت فقط
    }
}
