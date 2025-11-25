<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\TblTargatSmsResource\Pages;
use App\Models\TblTargatSms;
use App\Models\TblAccount;
use App\Models\ComparisonType;
use App\Models\Currency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TblTargatSmsResource extends Resource
{
    protected static ?string $model = TblTargatSms::class;

    protected static ?string $navigationGroup = '💬 تهيئة رسائل العامة';
    protected static ?string $navigationIcon  = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = ' إدارة جهات';
    protected static ?string $pluralLabel     = ' إدارة جهات';
    protected static ?string $modelLabel      = 'بديل جهات ';

    protected static ?string $tenantOwnershipRelationshipName = 'entity';
    protected static ?string $tenantRelationshipName          = 'tblTargatSms';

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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $form->schema([
            // ====== الكيان ======
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (! $state && $tenantId) {
                        $component->state($tenantId);
                    }
                }),

            // ====== حقل DB الفعلي لحساب SMS ======
            Forms\Components\Hidden::make('sms_account_id')
                ->dehydrated(true)
                ->required(fn (Get $get) => ! (bool) $get('all_accounts')),

            // ====== سطر 1: اسم الحساب + كافة الحسابات ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('sms_account_selector')
                    ->label('اسم الحساب')
                    ->placeholder('— اختر الحساب —')
                    ->options(function () use ($tenantId) {
                        return TblAccount::query()
                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                            ->orderBy('account_name')
                            ->pluck('account_name', 'id')
                            ->toArray();
                    })
                    ->default(fn (Get $get) => $get('sms_account_id'))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->dehydrated(false)
                    ->required(fn (Get $get) => ! (bool) $get('all_accounts'))
                    ->disabled(fn (Get $get) => (bool) $get('all_accounts'))
                    ->hidden(fn (Get $get) => (bool) $get('all_accounts'))
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('sms_account_id', $state ?: null);
                    })
                    ->columnSpan(10),

                Forms\Components\Toggle::make('all_accounts')
                    ->label('كافة الحسابات')
                    ->inline(false)
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $set('sms_account_selector', null);
                            $set('sms_account_id', null); // الموديل يحولها 0 عند الحفظ
                        }
                    })
                    ->columnSpan(2),
            ]),

            // ====== سطر 2: نوع العملية ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('transfer_type')
                    ->label('نوع العملية')
                    ->options([
                        1 => 'قبض',
                        2 => 'توريد',
                    ])
                    ->required()
                    ->native(false)
                    ->live()
                    ->columnSpan(12),
            ]),

            // ====== سطر 3: نوع المقارنة + المبالغ ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('comparison_type_id')
                    ->label('نوع مقارنة المبلغ')
                    ->options(fn () => ComparisonType::query()
                        ->orderBy('sort_order')
                        ->pluck('label_ar', 'id')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $code = ComparisonType::whereKey($state)->value('code');
                        if ($code !== 'between') {
                            $set('amount_max', null);
                        }
                    })
                    ->columnSpan(4),

                Forms\Components\TextInput::make('amount')
                    ->label('المبلغ (من)')
                    ->numeric()
                    ->rules(['nullable', 'numeric', 'min:0'])
                    ->required(fn (Get $get) => ! empty($get('comparison_type_id')))
                    ->validationAttribute('المبلغ (من)')
                    ->columnSpan(4),

                Forms\Components\TextInput::make('amount_max')
                    ->label('المبلغ (إلى)')
                    ->numeric()
                    ->rules(['nullable', 'numeric', 'min:0'])
                    ->rule(function (Get $get) {
                        return function (string $attribute, $value, \Closure $fail) use ($get) {
                            $typeId = $get('comparison_type_id');
                            if (! $typeId) {
                                return;
                            }

                            $code = ComparisonType::whereKey($typeId)->value('code');
                            if ($code !== 'between') {
                                return;
                            }

                            $min = $get('amount');
                            $max = $value;

                            if ($min === null || $max === null) {
                                return;
                            }

                            if (! is_numeric($min) || ! is_numeric($max)) {
                                return;
                            }

                            if ((float) $max < (float) $min) {
                                $fail('يجب أن يكون (إلى) أكبر من أو يساوي (من).');
                            }
                        };
                    })
                    ->required(function (Get $get) {
                        $typeId = $get('comparison_type_id');
                        if (! $typeId) {
                            return false;
                        }

                        $code = ComparisonType::whereKey($typeId)->value('code');

                        return $code === 'between';
                    })
                    ->visible(function (Get $get) {
                        $typeId = $get('comparison_type_id');
                        if (! $typeId) {
                            return false;
                        }

                        $code = ComparisonType::whereKey($typeId)->value('code');

                        return $code === 'between';
                    })
                    ->validationAttribute('المبلغ (إلى)')
                    ->columnSpan(4),
            ]),

            // ====== سطر 4: العملة + كافة العملات ======
            Forms\Components\Grid::make(12)->schema([
                // واجهي فقط – يُرسل في $data ونستخدمه في الحفظ
                Forms\Components\Toggle::make('all_currencies_ui')
                    ->label('كافة العملات')
                    ->inline(false)
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(function (bool $state, callable $set) {
                        if ($state) {
                            // امسح اختيار العملة من الواجهة
                            $set('currency_id', null);
                        }
                    })
                    ->afterStateHydrated(function (Forms\Components\Toggle $component, $state, Get $get) {
                        // عند فتح السجل: لو currency_id = 0 ⇒ فعّل "كافة العملات"
                        if ((int) $get('currency_id') === 0) {
                            $component->state(true);
                        }
                    })
                    ->dehydrated(true)  // يوصل لـ الـ form data عشان نستخدمه مع currency_id
                    ->columnSpan(2),

                Forms\Components\Select::make('currency_id')
                    ->label('العملة')
                    ->placeholder('— اختر العملة —')
                    ->relationship(
                        name: 'currencyRel',
                        titleAttribute: 'currencie_name',
                        modifyQueryUsing: function (Builder $query) use ($tenantId) {
                            $query->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                                ->orderBy('currencie_name');
                        }
                    )
                    ->searchable()
                    ->preload()
                    ->required(fn (Get $get) => ! (bool) $get('all_currencies_ui'))
                    ->disabled(fn (Get $get) => (bool) $get('all_currencies_ui'))
                    ->hidden(fn (Get $get) => (bool) $get('all_currencies_ui'))
                    ->afterStateHydrated(function (Forms\Components\Select $component, $state, callable $set) {
                        // لو في القاعدة 0 ⇒ نخليه null في الكمبو
                        if ((int) $state === 0) {
                            $component->state(null);
                        }
                    })
                    ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                        return Currency::query()
                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                            ->when($search, fn ($q) => $q->where('currencie_name', 'like', "%{$search}%"))
                            ->orderBy('currencie_name')
                            ->limit(50)
                            ->pluck('currencie_name', 'id')
                            ->toArray();
                    })
                    ->getOptionLabelUsing(function ($value): ?string {
                        if (blank($value)) {
                            return null;
                        }

                        return Currency::whereKey($value)->value('currencie_name');
                    })
                    // هنا السحر: لو "كافة العملات" = true نخزّن 0 دايمًا
                    ->dehydrateStateUsing(function ($state, Get $get) {
                        if ($get('all_currencies_ui')) {
                            return 0; // شرط جازم: كافة العملات ⇒ 0
                        }

                        return $state ?: null;
                    })
                    ->dehydrated(true)
                    ->columnSpan(10),
            ]),

            // ====== سطر 5: الجهة + الجهة البديلة ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('original_party')
                    ->label('الجهة')
                    ->maxLength(255)
                    ->nullable()
                    ->columnSpan(6),

                Forms\Components\TextInput::make('alternate_party')
                    ->label('الجهة البديلة')
                    ->maxLength(255)
                    ->nullable()
                    ->columnSpan(6),
            ]),
        ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('smsAccount.account_name')
                    ->label('اسم الحساب')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->all_accounts ? '— كافة الحسابات —' : ($state ?: '-')
                    )
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('transfer_type')
                    ->label('نوع العملية')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        1 => 'قبض',
                        2 => 'توريد',
                        default => '-',
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('comparisonType.label_ar')
                    ->label('نوع المقارنة')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('amount_rule_label')
                    ->label('شرط المبلغ')
                    ->state(fn ($record) => $record->amount_rule_label)
                    ->formatStateUsing(fn ($state) => static::stripTrailingZerosInText($state)),

                Tables\Columns\TextColumn::make('currencyRel.currencie_name')
                    ->label('العملة')
                    ->formatStateUsing(fn ($state, $record) =>
                        ((int) $record->currency_id === 0)
                            ? '— كافة العملات —'
                            : ($state ?: '-')
                    )
                    ->sortable()
                    ->searchable(),

                Tables\Columns\IconColumn::make('all_accounts')
                    ->label('كافة الحسابات')
                    ->boolean(),

                Tables\Columns\TextColumn::make('original_party')
                    ->label('الجهة')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('alternate_party')
                    ->label('الجهة البديلة')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('أُنشئ')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ])
            ->paginated([25, 50, 100]);
    }

    protected static function stripTrailingZerosInText(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        return preg_replace_callback('/\d+\.\d+/', function ($matches) {
            $number = $matches[0];
            $number = rtrim(rtrim($number, '0'), '.');
            return $number;
        }, $text);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTblTargatSms::route('/'),
        ];
    }
}
