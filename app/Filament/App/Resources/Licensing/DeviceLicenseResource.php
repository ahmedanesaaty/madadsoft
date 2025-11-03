<?php

namespace App\Filament\App\Resources\Licensing;

use App\Models\DeviceLicense;
use App\Models\EntityEmployee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DeviceLicenseResource extends Resource
{
    protected static ?string $model = DeviceLicense::class;

    protected static bool $isScopedToTenant = false;
    protected static ?string $tenantOwnershipRelationshipName = null;

    protected static ?string $navigationGroup = '🔑 الترخيص • 👥 إدارة الموظفين • ';
    protected static ?string $navigationIcon  = 'heroicon-o-key';
    protected static ?string $navigationLabel = 'تراخيص الأجهزة';
    protected static ?int    $navigationSort  = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getNavigationBadge(): ?string
    {
        $accountId = optional(filament()->auth()->user())->id;
        if (!$accountId) return null;

        $cacheKey = 'nav_badge:device_licenses:user:' . $accountId . ':inactive_count';
        $count = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($accountId) {
            return DeviceLicense::query()
                ->where('account_id', $accountId)
                ->where('status', 'inactive')
                ->count();
        });

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('account_id')
                ->hidden()
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) {
                    if (!$state) {
                        $userId = optional(filament()->auth()->user())->id;
                        $component->state($userId);
                    }
                })
                ->required(),

            Grid::make(2)->schema([
                TextInput::make('device_uid')->label('معرّف الجهاز')->required(),
                TextInput::make('device_name')->label('اسم الجهاز'),
                TextInput::make('hardware_serial')->label('الرقم التسلسلي'),
                TextInput::make('machine_id')->label('معرّف اللوحة'),

                // 👇 اختيار الموظف المرتبط بالترخيص (اختياري)
                Select::make('employee_id')
                    ->label('الموظف')
                    ->placeholder('— اختر الموظف —')
                    ->searchable()
                    ->preload()
                    ->options(function () {
                        $user = filament()->auth()->user();
                        $entityId = (int) ($user->current_team_id ?? $user->id);
                        return EntityEmployee::query()
                            ->where('entity_id', $entityId)
                            ->where('active', true)
                            ->orderBy('employee_name')
                            ->pluck('employee_name', 'id')
                            ->toArray();
                    })
                    ->native(false),

                Select::make('status')->label('الحالة')
                    ->options([
                        'active'   => 'مرخّص',
                        'inactive' => 'غير مرخّص',
                    ])
                    ->required()
                    ->native(false),

                DateTimePicker::make('starts_at')
                    ->label('تاريخ البدء')
                    ->seconds(false)
                    ->default(fn () => now()),

                DateTimePicker::make('ends_at')
                    ->label('تاريخ الانتهاء')
                    ->seconds(false),
            ]),

            Textarea::make('notes')->label('ملاحظات')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        $accountId = optional(filament()->auth()->user())->id;

        return $table
            ->striped()
            ->columns([
                TextColumn::make('device_uid')->label('معرّف الجهاز')->searchable()->copyable(),
                TextColumn::make('device_name')->label('اسم الجهاز')->searchable()->toggleable(),
                TextColumn::make('hardware_serial')->label('الرقم التسلسلي')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('machine_id')->label('معرّف اللوحة')->searchable()->toggleable(isToggledHiddenByDefault: true),

                // 👇 إظهار اسم الموظف
                TextColumn::make('employee.employee_name')
                    ->label('الموظف')
                    ->searchable()
                    ->toggleable(),

                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn (string $state) => [
                        'active'   => 'مرخّص',
                        'inactive' => 'غير مرخّص',
                    ][$state] ?? $state)
                    ->colors([
                        'success'   => fn ($state) => $state === 'active',
                        'secondary' => fn ($state) => $state === 'inactive',
                    ])
                    ->sortable(),

                TextColumn::make('starts_at')->label('يبدأ')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('ends_at')->label('ينتهي')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('created_at')->label('أُنشئ')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('updated_at')->label('آخر تعديل')->dateTime('Y-m-d H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'active'   => 'مرخّص',
                        'inactive' => 'غير مرخّص',
                    ]),
            ])
            ->headerActions([
                Action::make('refresh')
                    ->label('تحديث')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn () => null),
                Action::make('licenseSummary')
                    ->label(function () use ($accountId) {
                        if (!$accountId) return 'بدون مستخدم';
                        $pending = DeviceLicense::query()
                            ->where('account_id', $accountId)
                            ->where('status', 'inactive')
                            ->count();
                        return "غير مرخّص: {$pending}";
                    })
                    ->color('secondary')
                    ->disabled()
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

                Action::make('license')
                    ->label('ترخيص')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (DeviceLicense $record) => $record->status !== 'active')
                    ->action(function (DeviceLicense $record) {
                        $record->status    = 'active';
                        $record->starts_at = $record->starts_at ?? Carbon::now();
                        $record->save();
                    })
                    ->successNotificationTitle('تم الترخيص'),

                Action::make('revoke')
                    ->label('إلغاء الترخيص')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (DeviceLicense $record) => $record->status !== 'inactive')
                    ->action(function (DeviceLicense $record) {
                        $record->status = 'inactive';
                        $record->save();
                    })
                    ->successNotificationTitle('تم إلغاء الترخيص'),

                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل الترخيص')
                    ->form([
                        Grid::make(2)->schema([
                            Select::make('status')->label('الحالة')
                                ->options([
                                    'active'   => 'مرخّص',
                                    'inactive' => 'غير مرخّص',
                                ])
                                ->required()
                                ->native(false),

                            // 👇 اختيار/تغيير الموظف
                            Select::make('employee_id')
                                ->label('الموظف')
                                ->placeholder('— اختر الموظف —')
                                ->searchable()
                                ->preload()
                                ->options(function () {
                                    $user = filament()->auth()->user();
                                    $entityId = (int) ($user->current_team_id ?? $user->id);
                                    return EntityEmployee::query()
                                        ->where('entity_id', $entityId)
                                        ->where('active', true)
                                        ->orderBy('employee_name')
                                        ->pluck('employee_name', 'id')
                                        ->toArray();
                                })
                                ->native(false),

                            TextInput::make('device_name')->label('اسم الجهاز'),
                            TextInput::make('hardware_serial')->label('الرقم التسلسلي'),
                            TextInput::make('machine_id')->label('معرّف اللوحة'),

                            DateTimePicker::make('starts_at')->label('تاريخ البدء')->seconds(false),
                            DateTimePicker::make('ends_at')->label('تاريخ الانتهاء')->seconds(false),
                        ]),
                        Textarea::make('notes')->label('ملاحظات')->rows(3),
                    ])
                    ->mutateFormDataUsing(function (array $data): array {
                        if (!empty($data['starts_at']) && !empty($data['ends_at']) && $data['ends_at'] <= $data['starts_at']) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                'ends_at' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء.',
                            ]);
                        }
                        return $data;
                    }),

                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->modalHeading('حذف السجل')
                    ->modalDescription('سيتم حذف سجل الترخيص نهائيًا.')
                    ->modalSubmitActionLabel('تأكيد الحذف')
                    ->modalCancelActionLabel('إلغاء')
                    ->successNotificationTitle('تم الحذف')
                    ->failureNotificationTitle('تعذر الحذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد')
                        ->modalHeading('حذف السجلات المحددة')
                        ->modalSubmitActionLabel('تأكيد الحذف')
                        ->modalCancelActionLabel('إلغاء')
                        ->successNotificationTitle('تم حذف السجلات'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => DeviceLicenseResource\Pages\ListDeviceLicenses::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $accountId = optional(filament()->auth()->user())->id;
        $q = parent::getEloquentQuery()->latest()->with(['employee']); // 👈 لتحميل اسم الموظف بدون N+1

        return $accountId
            ? $q->where('account_id', $accountId)
            : $q->whereRaw('1=0');
    }
}
