<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\WhatsTransferResource\Pages;
use App\Models\Whatsapp\WhatsTransfer;
use App\Models\EntityEmployee;
use App\Models\TblAccount; // ✅ ربط حسابات الكيانات
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class WhatsTransferResource extends Resource
{
    protected static ?string $model = WhatsTransfer::class;

    protected static ?string $navigationGroup = '🟢📲 حوالات واتس اب رسائل نصية';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'إدارة الحوالات';
    protected static ?string $pluralLabel     = 'إدارة الحوالات';
    protected static ?string $modelLabel      = 'حوالة عميل';

    // تعدد المستأجرين مثل “إدارة الجهات”
    protected static ?string $tenantOwnershipRelationshipName = 'entity';
    protected static ?string $tenantRelationshipName          = 'whatsTransfers';

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function canViewAny(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WHATSAPP_TRANSFERS);
    }

    // شارة عدّاد خفيفة
    public static function getNavigationBadge(): ?string
    {
        $tenantId = optional(filament()->getTenant())->id;
        if (!$tenantId) return null;

        return (string) Cache::remember("wt_count_{$tenantId}", 10, function () use ($tenantId) {
            return WhatsTransfer::where('entity_id', $tenantId)->count();
        });
    }

    public static function getEloquentQuery(): Builder
    {
        // ✅ تفادي N+1: الاسم + الحساب
        return parent::getEloquentQuery()
            ->with(['employee', 'account']);
    }

    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $form->schema([
            // الكيان
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function (Forms\Components\Component $component, $state) use ($tenantId) {
                    if (!$state && $tenantId) {
                        $component->state($tenantId);
                    }
                }),

            // ✅ ID الحساب المرتبط (من tbl_accounts)
            Forms\Components\Hidden::make('account_id')
                ->dehydrated(true)
                ->nullable(),

            // ✅ تخزين اسم الحساب في from_contact (للتوافق مع القديم)
            Forms\Components\Hidden::make('from_contact')
                ->dehydrated(true)
                ->nullable(),

            // الصف 1
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('amount')
                    ->label('المبلغ')
                    ->numeric()
                    ->step('0.001')
                    ->required()
                    ->columnSpan(3),

                Forms\Components\TextInput::make('currency')
                    ->label('العملة')
                    ->maxLength(50)
                    ->required()
                    ->columnSpan(3),

                Forms\Components\Select::make('transfer_type')
                    ->label('نوع المستند')
                    ->options([
                        WhatsTransfer::TYPE_RECEIPT => 'قبض',
                        WhatsTransfer::TYPE_DEPOSIT => 'توريد',
                    ])
                    ->required()
                    ->columnSpan(4),

                Forms\Components\Toggle::make('status')
                    ->label('الحالة')
                    ->inline(false)
                    ->nullable()
                    ->columnSpan(2),
            ]),

            // الصف 1-ب: عمولة التحويل
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Toggle::make('commission_deducted')
                    ->label('خصم عمولة التحويل')
                    ->helperText('0 = صافي عمولة، 1 = تم خصم عمولة')
                    ->default(false)
                    ->inline(false)
                    ->live()
                    ->dehydrated(true)
                    ->columnSpan(3),

                Forms\Components\TextInput::make('commission_amount')
                    ->label('مبلغ العمولة')
                    ->numeric()
                    ->step('0.001')
                    ->rules(['nullable', 'numeric', 'min:0'])
                    ->required(fn (Get $get) => (bool) $get('commission_deducted'))
                    ->disabled(fn (Get $get) => ! (bool) $get('commission_deducted'))
                    ->dehydrated(true)
                    ->columnSpan(3),
            ]),

            // الصف 2: ✅ اختيار الحساب من كمبو + رقم الواتس
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('account_selector')
                    ->label('اسم الحساب')
                    ->placeholder('— اختر الحساب —')
                    ->options(function () use ($tenantId) {
                        if (!$tenantId) return [];
                        return TblAccount::query()
                            ->where('entity_id', $tenantId)
                            ->orderBy('account_name')
                            ->pluck('account_name', 'id')
                            ->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->dehydrated(false) // واجهي فقط
                    ->default(fn (Get $get) => $get('account_id')) // عند التعديل
                    ->required()
                    ->afterStateUpdated(function ($state, callable $set) use ($tenantId) {
                        if (!$state) {
                            $set('account_id', null);
                            $set('from_contact', null);
                            return;
                        }

                        // جلب اسم الحساب من الجدول
                        $name = TblAccount::query()
                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                            ->whereKey($state)
                            ->value('account_name');

                        $set('account_id', (int) $state);
                        $set('from_contact', $name ?: null);
                    })
                    ->columnSpan(6),

                Forms\Components\TextInput::make('whats_account')
                    ->label('رقم الواتس')
                    ->maxLength(191)
                    ->required()
                    ->columnSpan(6),
            ]),

            // الصف 3
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('target')
                    ->label('الجهة')
                    ->maxLength(191)
                    ->required()
                    ->columnSpan(6),

                Forms\Components\TextInput::make('alt_target')
                    ->label('الجهة البديلة')
                    ->maxLength(191)
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(6),
            ]),

            // الصف 4
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('sender_name')
                    ->label('اسم المرسل')
                    ->maxLength(191)
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(6),

                Forms\Components\TextInput::make('sender_mobile')
                    ->label('رقم المرسل')
                    ->maxLength(32)
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(6),
            ]),

            // الصف 5
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('rec_name')
                    ->label('اسم المستلم')
                    ->maxLength(191)
                    ->required()
                    ->columnSpan(6),

                Forms\Components\TextInput::make('rec_mobile')
                    ->label('رقم المستلم')
                    ->maxLength(32)
                    ->required()
                    ->columnSpan(6),
            ]),

            // الصف 6
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('city')
                    ->label('المدينة')
                    ->maxLength(191)
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(4),

                Forms\Components\TextInput::make('note')
                    ->label('ملاحظة')
                    ->maxLength(191)
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(4),

                Forms\Components\TextInput::make('org_msg')
                    ->label('الرسالة الأصلية')
                    ->maxLength(65535)
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(4),
            ]),

            // الصف 7: المصدر + المرجع + الموظف
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('message_type')
                    ->label('مصدر الإرسال')
                    ->options([
                        WhatsTransfer::MSG_WHATSAPP => 'واتساب',
                        WhatsTransfer::MSG_ANDROID  => 'الهاتف SMS',
                        WhatsTransfer::MSG_WINDOWS  => 'ويندوز',
                    ])
                    ->placeholder('اختر المصدر (اختياري)')
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(4),

                Forms\Components\TextInput::make('reference_number')
                    ->label('الرقم المرجعي')
                    ->maxLength(191)
                    ->placeholder('مثال: 2025-ABC-12345')
                    ->columnSpan(4),

                Forms\Components\Select::make('employee_id')
                    ->label('المستخدم (الموظف المُسجِّل)')
                    ->native(false)
                    ->searchable()
                    ->placeholder('— كافة الموظفين —')
                    ->options(function () use ($tenantId) {
                        if (!$tenantId) return [];
                        return EntityEmployee::query()
                            ->where('entity_id', (int) $tenantId)
                            ->orderBy('employee_name')
                            ->limit(50)
                            ->pluck('employee_name', 'id')
                            ->toArray();
                    })
                    ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                        if (!$tenantId) return [];
                        return EntityEmployee::query()
                            ->where('entity_id', (int) $tenantId)
                            ->when($search, fn ($q) => $q->where('employee_name', 'like', "%{$search}%"))
                            ->orderBy('employee_name')
                            ->limit(50)
                            ->pluck('employee_name', 'id')
                            ->toArray();
                    })
                    ->getOptionLabelUsing(function ($value) {
                        if (blank($value)) return '— كافة الموظفين —';
                        return EntityEmployee::whereKey($value)->value('employee_name') ?? '— كافة الموظفين —';
                    })
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? (int) $state : null)
                    ->nullable()
                    ->columnSpan(4),
            ]),

            // الصف 8
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Textarea::make('robot_result_message')
                    ->label('سبب الرفض')
                    ->rows(2)
                    ->maxLength(65535)
                    ->placeholder('سبب الرفض إن وُجد')
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpan(12),
            ]),
        ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->persistSearchInSession()
            ->persistSortInSession()
            ->striped()
            ->paginated([25, 50, 100])
            ->columns([
                // ✅ عرض اسم الحساب من tbl_accounts أو from_contact كاحتياط
                Tables\Columns\TextColumn::make('from_contact')
                    ->label('اسم حساب')
                    ->state(fn ($record) =>
                        $record->account?->account_name ?: $record->from_contact
                    )
                    ->limit(25)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('whats_account')
                    ->label('رقم حساب')
                    ->copyable()
                    ->limit(20)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->state(fn ($record) => static::formatAmount($record->amount))
                    ->alignRight()
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('rec_name')
                    ->label('اسم مستلم')
                    ->limit(25)
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('rec_mobile')
                    ->label('رقم مستلم')
                    ->copyable()
                    ->limit(20)
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('sender_name')
                    ->label('اسم المرسل')
                    ->limit(25)
                    ->toggleable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('sender_mobile')
                    ->label('رقم مرسل')
                    ->copyable()
                    ->limit(20)
                    ->toggleable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('transfer_type')
                    ->label('نوع مستند')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        WhatsTransfer::TYPE_RECEIPT => 'قبض',
                        WhatsTransfer::TYPE_DEPOSIT => 'توريد',
                        default => '-',
                    })
                    ->colors([
                        'success' => fn ($state) => (int) $state === WhatsTransfer::TYPE_RECEIPT,
                        'info'    => fn ($state) => (int) $state === WhatsTransfer::TYPE_DEPOSIT,
                    ])
                    ->icons([
                        'heroicon-o-arrow-down-circle' => fn ($state) => (int) $state === WhatsTransfer::TYPE_RECEIPT,
                        'heroicon-o-arrow-up-circle'   => fn ($state) => (int) $state === WhatsTransfer::TYPE_DEPOSIT,
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('target')
                    ->label('جهة التحويل')
                    ->limit(25)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('حالة الحوالة')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        1 => 'تمت مراجعته',
                        2 => 'مرفوض',
                        default => 'لم يتم مراجعته',
                    })
                    ->colors([
                        'success' => fn ($state) => (int) $state === 1,
                        'danger'  => fn ($state) => (int) $state === 2,
                        'warning' => fn ($state) => (int) $state !== 1 && (int) $state !== 2,
                    ])
                    ->icons([
                        'heroicon-o-check-badge'          => fn ($state) => (int) $state === 1,
                        'heroicon-o-x-circle'             => fn ($state) => (int) $state === 2,
                        'heroicon-o-exclamation-triangle' => fn ($state) => (int) $state !== 1 && (int) $state !== 2,
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('employee.employee_name')
                    ->label('المستخدم')
                    ->formatStateUsing(fn ($state) => $state ?: '— كافة الموظفين —')
                    ->badge()
                    ->color('primary')
                    ->toggleable(),

                Tables\Columns\BadgeColumn::make('message_type')
                    ->label('نوع الرسالة')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        WhatsTransfer::MSG_WHATSAPP => 'واتساب',
                        WhatsTransfer::MSG_ANDROID  => 'الهاتف SMS',
                        WhatsTransfer::MSG_WINDOWS  => 'ويندوز',
                        default => '-',
                    })
                    ->colors([
                        'success' => fn ($state) => (int) $state === WhatsTransfer::MSG_WHATSAPP,
                        'warning' => fn ($state) => (int) $state === WhatsTransfer::MSG_ANDROID,
                        'gray'    => fn ($state) => (int) $state === WhatsTransfer::MSG_WINDOWS,
                    ])
                    ->icons([
                        'heroicon-o-chat-bubble-left-right' => fn ($state) => (int) $state === WhatsTransfer::MSG_WHATSAPP,
                        'heroicon-o-device-phone-mobile'    => fn ($state) => (int) $state === WhatsTransfer::MSG_ANDROID,
                        'heroicon-o-computer-desktop'       => fn ($state) => (int) $state === WhatsTransfer::MSG_WINDOWS,
                    ])
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\BadgeColumn::make('commission_deducted')
                    ->label('عمولة التحويل')
                    ->formatStateUsing(fn ($state) => (int) $state === 1 ? 'تم خصم عمولة' : 'صافي عمولة')
                    ->colors([
                        'success' => fn ($state) => (int) $state === 1,
                        'gray'    => fn ($state) => (int) $state === 0,
                    ])
                    ->icons([
                        'heroicon-o-ticket' => fn ($state) => (int) $state === 1,
                        'heroicon-o-check'  => fn ($state) => (int) $state === 0,
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('commission_amount')
                    ->label('مبلغ العمولة')
                    ->state(fn ($record) => ((int) $record->commission_deducted === 1)
                        ? static::formatAmount($record->commission_amount)
                        : '—'
                    )
                    ->alignRight()
                    ->sortable(),

                Tables\Columns\TextColumn::make('org_msg')
                    ->label('الرسالة الأصلية')
                    ->limit(60)
                    ->tooltip(fn ($state) => $state)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('robot_result_message')
                    ->label('سبب الرفض')
                    ->limit(60)
                    ->tooltip(fn ($state) => $state)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('transfer_type')
                    ->label('نوع المستند')
                    ->options([
                        WhatsTransfer::TYPE_RECEIPT => 'قبض',
                        WhatsTransfer::TYPE_DEPOSIT => 'توريد',
                    ])
                    ->placeholder('كل الأنواع'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('حالة الحوالة')
                    ->options([
                        0 => 'لم يتم مراجعته',
                        1 => 'تمت مراجعته',
                        2 => 'مرفوض',
                    ])
                    ->placeholder('كل الحالات'),

                Tables\Filters\SelectFilter::make('message_type')
                    ->label('مصدر الرسالة')
                    ->options([
                        WhatsTransfer::MSG_WHATSAPP => 'واتساب',
                        WhatsTransfer::MSG_ANDROID  => 'الهاتف SMS',
                        WhatsTransfer::MSG_WINDOWS  => 'ويندوز',
                    ])
                    ->placeholder('كل المصادر'),

                Tables\Filters\SelectFilter::make('employee_id')
                    ->label('الموظف')
                    ->options(function () {
                        $tenantId = optional(filament()->getTenant())->id;
                        if (!$tenantId) return [];

                        return EntityEmployee::query()
                            ->where('entity_id', (int) $tenantId)
                            ->orderBy('employee_name')
                            ->pluck('employee_name', 'id')
                            ->toArray();
                    })
                    ->placeholder('كل الموظفين'),
            ])

            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('عرض حوالة')
                    ->modalCancelActionLabel('إغلاق'),

                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل حوالة')
                    ->modalSubmitActionLabel('حفظ')
                    ->modalCancelActionLabel('إغلاق'),

                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    protected static function formatAmount($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $str = (string) $value;

        if (str_contains($str, '.')) {
            $str = rtrim(rtrim($str, '0'), '.');
        }

        return $str;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWhatsTransfers::route('/'),
        ];
    }
}
