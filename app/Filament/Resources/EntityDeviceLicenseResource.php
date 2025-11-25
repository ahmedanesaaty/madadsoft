<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EntityDeviceLicenseResource\Pages;
use App\Models\Account;
use App\Models\DeviceLicense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class EntityDeviceLicenseResource extends Resource
{
    /**
     * الموديل الأساسي: كل صف = حساب (شركة) من جدول accounts
     */
    protected static ?string $model = Account::class;

    protected static ?string $navigationGroup  = 'إدارة الطلبات الشركات';
    protected static ?string $navigationIcon   = 'heroicon-o-device-phone-mobile';
    protected static ?string $navigationLabel  = 'تراخيص أجهزة الشركات';
    protected static ?string $modelLabel       = 'ترخيص جهاز حساب';
    protected static ?string $pluralModelLabel = 'تراخيص أجهزة الشركات';
    protected static ?int    $navigationSort   = 3;

    /**
     * كاش بسيط داخل الطلب الواحد حتى لا نكرر العد كثير
     *
     * @var array<int, array{total:int,active:int,inactive:int}>
     */
    protected static array $licenseStatsCache = [];

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    // شاشة إدارة فقط، لا ننشئ / نعدل / نحذف حسابات من هنا
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        // لا يوجد فورم رئيسي، كل شيء من خلال الأكشنات والنوافذ المنبثقة
        return $form->schema([]);
    }

    /**
     * استعلام الحسابات للأدمن: بدون أي سكوبات tenant
     */
    public static function getEloquentQuery(): Builder
    {
        return Account::query()
            ->withoutGlobalScopes();
        // ⚠️ انتبه: لا نضع orderBy هنا حتى لا يتكرر مع defaultSort في الجدول
    }

    /**
     * الاستعلام الأساسي لأجهزة حساب معيّن:
     * device_licenses.account_id = هذا الحساب
     */
    protected static function baseLicenseQueryForAccount(Account $account): Builder
    {
        return DeviceLicense::query()
            ->withoutGlobalScopes()
            ->where('account_id', $account->id);
    }

    /**
     * إرجاع إحصائيات الأجهزة لحساب معيّن:
     * total / active / inactive
     */
    protected static function getLicenseStats(Account $account): array
    {
        $id = $account->id;

        if (isset(static::$licenseStatsCache[$id])) {
            return static::$licenseStatsCache[$id];
        }

        $base = static::baseLicenseQueryForAccount($account);

        $total    = (clone $base)->count();
        $active   = (clone $base)->where('status', 'active')->count();
        $inactive = (clone $base)->where('status', 'inactive')->count();

        return static::$licenseStatsCache[$id] = [
            'total'    => $total,
            'active'   => $active,
            'inactive' => $inactive,
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            // الترتيب الوحيد: على id تصاعدي
            ->defaultSort('id', 'asc')
            ->columns([
                TextColumn::make('id')
                    ->label('م')
                    ->sortable()
                    ->width('60px'),

                // اسم الشركة / الحساب من جدول accounts
                TextColumn::make('name')
                    ->label('اسم الشركة / الجهة')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // === إجمالي الأجهزة (باستخدام default بدل formatStateUsing) ===
                TextColumn::make('device_licenses_count')
                    ->label('إجمالي الأجهزة')
                    ->badge()
                    ->default(function (Account $record): int {
                        $stats = static::getLicenseStats($record);
                        return $stats['total'];
                    }),

                // === الأجهزة المرخّصة ===
                TextColumn::make('active_licenses_count')
                    ->label('مرخّصة')
                    ->badge()
                    ->color('success')
                    ->default(function (Account $record): int {
                        $stats = static::getLicenseStats($record);
                        return $stats['active'];
                    }),

                // === الأجهزة غير المرخّصة ===
                TextColumn::make('inactive_licenses_count')
                    ->label('غير مرخّصة')
                    ->badge()
                    ->color('danger')
                    ->default(function (Account $record): int {
                        $stats = static::getLicenseStats($record);
                        return $stats['inactive'];
                    }),
            ])
            ->actions([
                // ===== زر "عرض" — ملخص سريع =====
                Action::make('show_summary')
                    ->label('عرض')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('ملخص تراخيص الحساب / الشركة')
                    ->modalWidth('md')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->form(function (Account $record) {
                        $stats    = static::getLicenseStats($record);
                        $total    = $stats['total'];
                        $active   = $stats['active'];
                        $inactive = $stats['inactive'];

                        $name = (string) ($record->name ?? ('#' . $record->id));

                        $html = new HtmlString(
                            '<div style="padding:16px 8px;line-height:1.9;text-align:right">' .
                                '<div style="margin-bottom:4px"><strong>الحساب / الشركة:</strong> ' . e($name) . '</div>' .
                                '<div><strong>إجمالي الأجهزة:</strong> ' . $total . '</div>' .
                                '<div><strong>مرخّصة:</strong> ' . $active . '</div>' .
                                '<div><strong>غير مرخّصة:</strong> ' . $inactive . '</div>' .
                            '</div>'
                        );

                        return [
                            Forms\Components\Placeholder::make('summary')
                                ->label('')
                                ->content($html),
                        ];
                    }),

                // ===== زر "ترخيص سريع" — يرخص كل الأجهزة غير المرخّصة دفعة واحدة =====
                Action::make('quick_license_all')
                    ->label('ترخيص سريع')
                    ->icon('heroicon-o-bolt')
                    ->color('warning')
                    // يظهر فقط إذا في أجهزة غير مرخّصة
                    ->visible(function (Account $record): bool {
                        $stats = static::getLicenseStats($record);
                        return $stats['inactive'] > 0;
                    })
                    ->requiresConfirmation()
                    ->modalHeading('ترخيص سريع لكل الأجهزة غير المرخّصة')
                    ->modalSubheading('سيتم تحويل كل الأجهزة غير المرخّصة إلى مرخّصة لهذا الحساب.')
                    ->modalButton('تنفيذ الترخيص')
                    ->action(function (Account $record) {
                        $query = static::baseLicenseQueryForAccount($record)
                            ->where('status', 'inactive');

                        $licensed = 0;
                        $now = now();

                        $query->chunkById(100, function ($devices) use (&$licensed, $now) {
                            /** @var \App\Models\DeviceLicense $dl */
                            foreach ($devices as $dl) {
                                $dl->status = 'active';
                                if (! $dl->starts_at) {
                                    $dl->starts_at = $now;
                                }
                                $dl->save();
                                $licensed++;
                            }
                        });

                        $msg = "تم ترخيص {$licensed} جهاز دفعة واحدة لهذا الحساب.";

                        Notification::make()
                            ->title('ترخيص سريع للأجهزة')
                            ->success()
                            ->body($msg)
                            ->send();
                    }),

                // ===== زر "ترخيص جهاز" — فقط الأجهزة غير المرخّصة =====
                Action::make('license_devices')
                    ->label('ترخيص جهاز')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->modalHeading(fn (Account $record) =>
                        'ترخيص أجهزة غير مرخّصة للحساب: ' .
                        (string) ($record->name ?? $record->id)
                    )
                    ->modalWidth('5xl')
                    ->modalSubmitActionLabel('حفظ الترخيص')
                    ->modalCancelActionLabel('إغلاق')
                    ->visible(function (Account $record): bool {
                        $stats = static::getLicenseStats($record);
                        return $stats['inactive'] > 0;
                    })
                    ->form(function (Account $record) {
                        $devices = static::baseLicenseQueryForAccount($record)
                            ->where('status', 'inactive')
                            ->orderByDesc('created_at')
                            ->limit(100)
                            ->get();

                        if ($devices->isEmpty()) {
                            return [
                                Forms\Components\Placeholder::make('empty')
                                    ->label('')
                                    ->content('لا توجد أجهزة غير مرخّصة حالياً لهذا الحساب.'),
                            ];
                        }

                        $rows = [];
                        foreach ($devices as $dl) {
                            $rows[] = [
                                'id'              => $dl->id,
                                'device_uid'      => $dl->device_uid,
                                'device_name'     => $dl->device_name,
                                'hardware_serial' => $dl->hardware_serial,
                                'machine_id'      => $dl->machine_id,
                                'status'          => $dl->status,
                                'license_now'     => true,
                            ];
                        }

                        $count    = count($rows);
                        $infoHtml = new HtmlString(
                            '<div style="padding:8px 4px 12px;text-align:right;font-size:13px;color:#4b5563">' .
                                'هذا الحساب لديه <strong style="color:#0f766e">' . $count . '</strong> جهاز/أجهزة غير مرخّصة جاهزة للترخيص.' .
                            '</div>'
                        );

                        return [
                            Forms\Components\Placeholder::make('info')
                                ->label('')
                                ->content($infoHtml),

                            Forms\Components\Repeater::make('devices')
                                ->label('الأجهزة غير المرخّصة')
                                ->default($rows)
                                ->columns(6)
                                ->columnSpanFull()
                                ->schema([
                                    Forms\Components\Hidden::make('id'),

                                    Forms\Components\TextInput::make('device_uid')
                                        ->label('معرّف الجهاز')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->columnSpan(2),

                                    Forms\Components\TextInput::make('device_name')
                                        ->label('اسم الجهاز')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->columnSpan(2),

                                    Forms\Components\Toggle::make('license_now')
                                        ->label('ترخيص هذا الجهاز الآن')
                                        ->inline(false)
                                        ->default(true)
                                        ->columnSpan(2),

                                    Forms\Components\TextInput::make('hardware_serial')
                                        ->label('الرقم التسلسلي')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->columnSpan(3),

                                    Forms\Components\TextInput::make('machine_id')
                                        ->label('معرّف اللوحة')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->columnSpan(3),
                                ]),
                        ];
                    })
                    ->action(function (Account $record, array $data) {
                        $rows = $data['devices'] ?? [];

                        $licensed = 0;
                        $skipped  = 0;

                        foreach ($rows as $row) {
                            $id = $row['id'] ?? null;
                            if (! $id) {
                                continue;
                            }

                            /** @var DeviceLicense|null $dl */
                            $dl = static::baseLicenseQueryForAccount($record)
                                ->whereKey($id)
                                ->first();

                            if (! $dl) {
                                continue;
                            }

                            $doLicense = ! empty($row['license_now']);

                            if (! $doLicense) {
                                $skipped++;
                                continue;
                            }

                            if ($dl->status !== 'active') {
                                $dl->status = 'active';

                                if (! $dl->starts_at) {
                                    $dl->starts_at = now();
                                }

                                $dl->save();
                                $licensed++;
                            }
                        }

                        $msg = "تم ترخيص {$licensed} جهاز لهذا الحساب.";
                        if ($skipped > 0) {
                            $msg .= " (عدد {$skipped} جهاز بدون تغيير).";
                        }

                        Notification::make()
                            ->title('نتيجة ترخيص الأجهزة')
                            ->success()
                            ->body($msg)
                            ->send();
                    }),

                // ===== زر "تعديل / إدارة" — يعرض كل الأجهزة (مرخّصة وغير مرخّصة)
                // مع إمكانية تغيير الحالة أو الحذف فقط =====
                Action::make('manage_devices')
                    ->label('تعديل / إدارة')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->color('secondary')
                    ->modalHeading(fn (Account $record) =>
                        'إدارة أجهزة الحساب: ' .
                        (string) ($record->name ?? $record->id)
                    )
                    ->modalWidth('7xl')
                    ->modalSubmitActionLabel('حفظ التغييرات')
                    ->modalCancelActionLabel('إغلاق')
                    ->form(function (Account $record) {
                        $devices = static::baseLicenseQueryForAccount($record)
                            ->orderByDesc('created_at')
                            ->limit(100)
                            ->get();

                        if ($devices->isEmpty()) {
                            return [
                                Forms\Components\Placeholder::make('empty')
                                    ->label('')
                                    ->content('لا توجد أي أجهزة مسجّلة لهذا الحساب حتى الآن.'),
                            ];
                        }

                        $rows = [];
                        foreach ($devices as $dl) {
                            $labelParts = [];

                            if ($dl->device_name) {
                                $labelParts[] = $dl->device_name;
                            }

                            if ($dl->device_uid) {
                                $labelParts[] = 'UID: ' . $dl->device_uid;
                            }

                            if ($dl->hardware_serial) {
                                $labelParts[] = 'SN: ' . $dl->hardware_serial;
                            }

                            $rows[] = [
                                'id'           => $dl->id,
                                'device_label' => implode(' | ', $labelParts) ?: ('#' . $dl->id),
                                'status'       => $dl->status,
                                'delete_flag'  => false,
                            ];
                        }

                        return [
                            Forms\Components\Repeater::make('devices')
                                ->label('أجهزة هذا الحساب')
                                ->default($rows)
                                ->columns(4)
                                ->columnSpanFull()
                                ->schema([
                                    Forms\Components\Hidden::make('id'),

                                    // نص للقراءة فقط يوضح معلومات الجهاز
                                    Forms\Components\Placeholder::make('device_label')
                                        ->label('الجهاز')
                                        ->content(fn ($state) => $state)
                                        ->columnSpan(2),

                                    // تغيير حالة الجهاز فقط
                                    Forms\Components\Select::make('status')
                                        ->label('الحالة')
                                        ->options([
                                            'active'   => 'مرخّص',
                                            'inactive' => 'غير مرخّص',
                                        ])
                                        ->native(false)
                                        ->columnSpan(1),

                                    // حذف الجهاز
                                    Forms\Components\Toggle::make('delete_flag')
                                        ->label('حذف هذا الجهاز')
                                        ->inline(false)
                                        ->columnSpan(1),
                                ]),
                        ];
                    })
                    ->action(function (Account $record, array $data) {
                        $rows = $data['devices'] ?? [];

                        $updated = 0;
                        $deleted = 0;

                        foreach ($rows as $row) {
                            $id = $row['id'] ?? null;
                            if (! $id) {
                                continue;
                            }

                            /** @var DeviceLicense|null $dl */
                            $dl = static::baseLicenseQueryForAccount($record)
                                ->whereKey($id)
                                ->first();

                            if (! $dl) {
                                continue;
                            }

                            // حذف الجهاز لو تم تفعيل الفلاق
                            if (! empty($row['delete_flag'])) {
                                $dl->delete();
                                $deleted++;
                                continue;
                            }

                            // تحديث حالة الترخيص فقط
                            if (isset($row['status'])) {
                                $dl->status = $row['status'];
                            }

                            $dl->save();
                            $updated++;
                        }

                        $msg = "تم تحديث {$updated} جهاز، وحذف {$deleted} جهاز.";
                        Notification::make()
                            ->title('تم حفظ تغييرات تراخيص الأجهزة')
                            ->success()
                            ->body($msg)
                            ->send();
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEntityDeviceLicenses::route('/'),
        ];
    }
}
