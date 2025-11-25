<?php

namespace App\Filament\App\Resources;

use App\Enums\SystemModule;
use App\Filament\App\Resources\SmsAccountResource\Pages;
use App\Models\SmsAccount;
use App\Models\Currency;
use App\Models\TblAccount;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SmsAccountResource extends Resource
{
    protected static ?string $model = SmsAccount::class;

    protected static ?string $navigationGroup = '💬 تهيئة رسائل العامة';
    protected static ?string $navigationIcon  = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'ربط رسائل نصية SMS ';
    protected static ?string $pluralLabel     = 'ربط رسائل SMS';
    protected static ?string $modelLabel      = 'رقم SMS';

    // ملكية التينانت فقط
    protected static ?string $tenantOwnershipRelationshipName = 'entity';

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = Filament::getTenant();

        return (bool) $tenant?->hasModuleAccess(SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function canViewAny(): bool
    {
        $tenant = Filament::getTenant();

        return (bool) $tenant?->hasModuleAccess(SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function form(Form $form): Form
    {
        $tenantId = optional(Filament::getTenant())?->id;

        return $form->schema([
            // تثبيت entity_id من التينانت
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (! $state && $tenantId) {
                        $component->state((int) $tenantId);
                    }
                }),

            Forms\Components\Section::make('إضافة/تعديل رقم SMS')
                ->schema([
                    // حقل مخفي لتخزين اسم الحساب (يتعبأ تلقائياً من الكمبو)
                    Forms\Components\Hidden::make('account_name')
                        ->dehydrated(true),

                    // كمبو اسم الحساب مربوط بجدول tbl_accounts (حفظ account_id + account_name)
                    Forms\Components\Select::make('account_id')
                        ->label('اسم الحساب')
                        ->required()
                        // 👇 منع تكرار نفس account_id في جدول sms_accounts (مع تجاهل السجل الحالي عند التعديل)
                        ->unique(ignoreRecord: true)
                        ->native(false)
                        ->placeholder('— اختر الحساب —')
                        ->options(function () use ($tenantId) {
                            if (! $tenantId) {
                                return [];
                            }

                            return TblAccount::query()
                                ->where('entity_id', (int) $tenantId)
                                ->where('active', true)
                                ->orderBy('account_name')
                                ->pluck('account_name', 'id')
                                ->toArray();
                        })
                        ->searchable()
                        ->preload()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if (! $state) {
                                $set('account_name', null);

                                return;
                            }

                            $name = TblAccount::whereKey((int) $state)->value('account_name');
                            $set('account_name', $name);
                        })
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('phone_number')
                        ->label('رقم الهاتف')
                        ->required()
                        ->maxLength(20)
                        ->extraAttributes(['dir' => 'ltr'])
                        ->columnSpan(1),

                    Forms\Components\Select::make('transfer_type')
                        ->label('نوع العملية')
                        ->required()
                        ->options([
                            1 => 'قبض',
                            2 => 'توريد',
                        ])
                        ->native(false)
                        ->placeholder('— اختر نوع العملية —')
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('active')
                        ->label('مُفعّل')
                        ->inline(false)
                        ->default(true)
                        ->columnSpan(1),

                    // ====== العملات ======
                    Forms\Components\Toggle::make('all_currencies')
                        ->label('— كافة العملات —')
                        ->helperText('عند التفعيل يتم تعطيل اختيار العملة وتُخزَّن القيمة 0.')
                        ->default(false)
                        ->live()
                        ->dehydrated(false) // حقل وهمي لا يُحفظ في DB
                        ->afterStateUpdated(function (bool $state, Set $set) {
                            $set('currency_id', $state ? 0 : null);
                        })
                        ->afterStateHydrated(function ($component, $state, $record) {
                            if ($record && (int) $record->currency_id === 0) {
                                $component->state(true);
                            }
                        })
                        ->columnSpan(1),

                    Forms\Components\Select::make('currency_id')
                        ->label('العملة')
                        ->placeholder('— اختر العملة —')
                        ->options(function () use ($tenantId) {
                            $base = [0 => '— كافة العملات —'];

                            if (! $tenantId) {
                                return $base;
                            }

                            $list = Currency::query()
                                ->where('entity_id', (int) $tenantId)
                                ->orderBy('currencie_name')
                                ->pluck('currencie_name', 'id')
                                ->toArray();

                            return $base + $list;
                        })
                        ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                            $base = [0 => '— كافة العملات —'];

                            if (! $tenantId) {
                                return $base;
                            }

                            return $base + Currency::query()
                                ->where('entity_id', (int) $tenantId)
                                ->when($search, fn ($q) => $q->where('currencie_name', 'like', "%{$search}%"))
                                ->orderBy('currencie_name')
                                ->limit(50)
                                ->pluck('currencie_name', 'id')
                                ->toArray();
                        })
                        ->getOptionLabelUsing(function ($value) {
                            if ($value === null) {
                                return null;
                            }

                            if ((int) $value === 0) {
                                return '— كافة العملات —';
                            }

                            return Currency::whereKey((int) $value)->value('currencie_name');
                        })
                        ->createOptionForm([
                            Forms\Components\TextInput::make('currencie_name')
                                ->label('اسم العملة (عربي)')
                                ->required()
                                ->maxLength(100),
                        ])
                        ->createOptionAction(function (Action $action) {
                            return $action
                                ->label('إضافة عملة')
                                ->modalHeading('إضافة عملة')
                                ->modalSubmitActionLabel('حفظ')
                                ->modalWidth('md');
                        })
                        ->createOptionUsing(function (array $data) use ($tenantId) {
                            $name = trim((string) ($data['currencie_name'] ?? ''));

                            if ($name === '') {
                                throw ValidationException::withMessages([
                                    'currencie_name' => 'الاسم بالعربي مطلوب.',
                                ]);
                            }

                            if (! $tenantId) {
                                throw ValidationException::withMessages([
                                    'currencie_name' => 'لا يوجد كيان نشط.',
                                ]);
                            }

                            return DB::transaction(function () use ($tenantId, $name) {
                                $id = Currency::where('entity_id', (int) $tenantId)
                                    ->where('currencie_name', $name)
                                    ->value('id');

                                if ($id) {
                                    return (int) $id;
                                }

                                $currency = Currency::create([
                                    'entity_id'      => (int) $tenantId,
                                    'currencie_name' => $name,
                                ]);

                                return (int) $currency->getKey();
                            });
                        })
                        ->searchable()
                        ->native(false)
                        ->required(fn (Get $get) => ! (bool) $get('all_currencies'))
                        ->disabled(fn (Get $get) => (bool) $get('all_currencies'))
                        ->columnSpan(1),

                    // اسم الجهة (Target)
                    Forms\Components\TextInput::make('target_name')
                        ->label('اسم الجهة')
                        ->maxLength(191)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('note')
                        ->label('ملاحظة')
                        ->rows(3)
                        ->maxLength(1000)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        $tenantId = optional(Filament::getTenant())?->id;

        return $table
            ->columns([
                TextColumn::make('account_name')
                    ->label('اسم الحساب')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone_number')
                    ->label('رقم الهاتف')
                    ->searchable()
                    ->sortable()
                    ->extraAttributes(['dir' => 'ltr']),

                Tables\Columns\BadgeColumn::make('transfer_type')
                    ->label('النوع')
                    ->colors([
                        'success' => fn ($state) => (int) $state === 1, // قبض
                        'info'    => fn ($state) => (int) $state === 2, // توريد
                    ])
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        1 => 'قبض',
                        2 => 'توريد',
                        default => 'غير محدد',
                    })
                    ->sortable(),

                TextColumn::make('currency_id')
                    ->label('العملة')
                    ->formatStateUsing(function ($state, $record) {
                        if ((int) $record->currency_id === 0) {
                            return '— كافة العملات —';
                        }

                        return Currency::whereKey((int) $record->currency_id)->value('currencie_name') ?: '—';
                    })
                    ->sortable(),

                TextColumn::make('target_name')
                    ->label('اسم الجهة')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                IconColumn::make('active')
                    ->label('مُفعّل')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->sortable(),

                TextColumn::make('note')
                    ->label('ملاحظة')
                    ->limit(40)
                    ->tooltip(fn ($record) => (string) $record->note ?: null)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('أُنشئ')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                SelectFilter::make('transfer_type')
                    ->label('النوع')
                    ->options([
                        1 => 'قبض',
                        2 => 'توريد',
                    ]),

                TernaryFilter::make('active')
                    ->label('مُفعّل'),

                SelectFilter::make('currency_id')
                    ->label('العملة')
                    ->options(function () use ($tenantId) {
                        $base = [0 => '— كافة العملات —'];

                        if (! $tenantId) {
                            return $base;
                        }

                        $list = Currency::query()
                            ->where('entity_id', (int) $tenantId)
                            ->orderBy('currencie_name')
                            ->pluck('currencie_name', 'id')
                            ->toArray();

                        return $base + $list;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل رقم SMS')
                    ->modalWidth('3xl'),

                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('إضافة رقم')
                    ->modalHeading('إضافة رقم SMS')
                    ->modalWidth('3xl'),
            ])
            ->defaultSort('id', 'desc')
            ->paginated([25, 50, 100]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSmsAccounts::route('/'),
        ];
    }
}
