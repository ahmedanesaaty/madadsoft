<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\TblTargatResource\Pages;
use App\Models\TblTargat;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\ComparisonType;
use App\Models\Currency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class TblTargatResource extends Resource
{
    protected static ?string $model = TblTargat::class;

    protected static ?string $navigationGroup = '💬 تهيئة رسائل واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'إدارة الجهات';
    protected static ?string $pluralLabel     = 'إدارة الجهات';
    protected static ?string $modelLabel      = 'بديل جهات';

    protected static ?string $tenantOwnershipRelationshipName = 'entity';
    protected static ?string $tenantRelationshipName          = 'tblTargats';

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
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) $component->state($tenantId);
                }),

            // نخزّن ID المجموعة داخليًا (مخفي)
            Forms\Components\Hidden::make('wa_group_id')
                ->dehydrated(true)
                ->required(fn (Get $get) => ! $get('all_accounts'))
                ->rule(fn (Get $get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                    if (! $get('all_accounts') && empty($value)) {
                        $fail('اختر المجموعة أو فعّل "كافة المجموعات".');
                    }
                }),

            // الصف 1: اختيار المجموعة + كافة المجموعات
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('group_selector')
                    ->label('اسم المجموعة')
                    ->placeholder('— اختر المجموعة —')
                    ->options(function () use ($tenantId) {
                        return WhatsGroupLink::query()
                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                            ->orderBy('display_name')
                            ->pluck('display_name', 'id')
                            ->toArray();
                    })
                    ->default(fn (Get $get) => $get('wa_group_id'))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->dehydrated(false) // ليس عمود DB
                    ->required(fn (Get $get) => ! $get('all_accounts'))
                    ->disabled(fn (Get $get) => (bool) $get('all_accounts'))
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('wa_group_id', $state ?: null); // نخزّن الـID فقط
                        $set('targatname', null);            // لا نحفظ اسمًا نصيًا
                    })
                    ->columnSpan(10),

                Forms\Components\Toggle::make('all_accounts')
                    ->label('كافة المجموعات')
                    ->inline(false)
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            // عند اختيار كافة المجموعات:
                            // 1) اخفِ وأفرغ كمبو المجموعة (ويُحفظ wa_group_id = null)
                            $set('group_selector', null);
                            $set('wa_group_id', null);
                            $set('targatname', null);
                            // 2) اخفِ كمبو نوع العملية واحفظ القيمة 0
                            $set('operation_type', 0);
                        } else {
                            // عند إلغاء كافة المجموعات: أعد نوع العملية إلى null ليختاره المستخدم
                            $set('operation_type', null);
                        }
                    })
                    ->columnSpan(2),
            ]),

            // الصف 2: نوع المقارنة + المبالغ
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('comparison_type_id')
                    ->label('نوع مقارنة المبلغ')
                    ->options(fn () => ComparisonType::query()
                        ->orderBy('sort_order')
                        ->pluck('label_ar','id')
                        ->toArray())
                    ->placeholder('')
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
                    ->required(fn (Get $get) => !empty($get('comparison_type_id')))
                    ->validationAttribute('المبلغ (من)')
                    ->columnSpan(4),

                Forms\Components\TextInput::make('amount_max')
                    ->label('المبلغ (إلى)')
                    ->numeric()
                    ->rules(['nullable', 'numeric', 'min:0'])
                    ->rule(function (Get $get) {
                        return function (string $attribute, $value, \Closure $fail) use ($get) {
                            $typeId = $get('comparison_type_id');
                            if (!$typeId) return;
                            $code = ComparisonType::whereKey($typeId)->value('code');
                            if ($code !== 'between') return;

                            $min = $get('amount');
                            $max = $value;
                            if ($min === null || $max === null) return;
                            if (!is_numeric($min) || !is_numeric($max)) return;

                            if ((float)$max < (float)$min) {
                                $fail('يجب أن يكون (إلى) أكبر من أو يساوي (من).');
                            }
                        };
                    })
                    ->required(function (Get $get) {
                        $typeId = $get('comparison_type_id');
                        if (!$typeId) return false;
                        $code = ComparisonType::whereKey($typeId)->value('code');
                        return $code === 'between';
                    })
                    ->visible(function (Get $get) {
                        $typeId = $get('comparison_type_id');
                        if (!$typeId) return false;
                        $code = ComparisonType::whereKey($typeId)->value('code');
                        return $code === 'between';
                    })
                    ->validationAttribute('المبلغ (إلى)')
                    ->columnSpan(4),
            ]),

            // الصف 3: العملة + كافة العملات + نوع العملية (كمبو)
            Forms\Components\Grid::make(12)->schema([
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
                    ->required(fn (Get $get) => ! $get('all_currencies'))
                    ->disabled(fn (Get $get) => (bool) $get('all_currencies'))
                    ->dehydrated(fn (Get $get) => ! $get('all_currencies'))
                    ->live()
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
                        if (blank($value)) return null;
                        return Currency::whereKey($value)->value('currencie_name');
                    })
                    ->createOptionForm([
                        Forms\Components\TextInput::make('currencie_name')
                            ->label('اسم العملة (عربي)')
                            ->maxLength(100)
                            ->required(),
                    ])
                    ->createOptionAction(function (Action $action) {
                        return $action
                            ->label('إضافة عملة')
                            ->modalHeading('إضافة عملة')
                            ->modalSubmitActionLabel('حفظ')
                            ->modalWidth('md');
                    })
                    ->createOptionUsing(function (array $data) use ($tenantId) {
                        try {
                            $name = trim((string)($data['currencie_name'] ?? ''));
                            if ($name === '') {
                                throw ValidationException::withMessages([
                                    'currencie_name' => 'الاسم بالعربي مطلوب.',
                                ]);
                            }
                            if (!$tenantId) {
                                throw ValidationException::withMessages([
                                    'currencie_name' => 'لا يوجد كيان نشط (tenant).',
                                ]);
                            }

                            return DB::transaction(function () use ($tenantId, $name) {
                                $id = Currency::where('entity_id', $tenantId)
                                    ->where('currencie_name', $name)
                                    ->value('id');

                                if ($id) {
                                    return $id;
                                }

                                $currency = Currency::create([
                                    'entity_id'      => $tenantId,
                                    'currencie_name' => $name,
                                ]);

                                return $currency->getKey();
                            });
                        } catch (\Throwable $e) {
                            Log::error('Currency create failed', [
                                'error' => $e->getMessage(),
                            ]);
                            throw ValidationException::withMessages([
                                'currencie_name' => 'فشل حفظ العملة: '.$e->getMessage(),
                            ]);
                        }
                    })
                    ->columnSpan(4),

                Forms\Components\Toggle::make('all_currencies')
                    ->label('كافة العملات')
                    ->inline(false)
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) $set('currency_id', null);
                    })
                    ->columnSpan(2),

                // ✅ نوع العملية* (نوع المستند): كمبو 1=قبض، 2=توريد
                Forms\Components\Select::make('operation_type')
                    ->label('نوع العملية *')
                    ->placeholder('— اختر نوع العملية —')
                    ->options([
                        1 => 'قبض',
                        2 => 'توريد',
                    ])
                    ->required(fn (Get $get) => ! $get('all_accounts'))
                    ->disabled(fn (Get $get) => (bool) $get('all_accounts'))
                    ->hidden(fn (Get $get) => (bool) $get('all_accounts'))
                    ->dehydrated(true) // دائمًا نرحّل القيمة
                    ->live()
                    ->columnSpan(6),
            ]),

            // الصف 4
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('original_party')
                    ->label('الجهة الأصلية')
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
                Tables\Columns\TextColumn::make('operation_type')
                    ->label('نوع العملية')
                    ->formatStateUsing(fn ($state) => match((int)$state){
                        1 => 'قبض',
                        2 => 'توريد',
                        0 => '— كافة —',
                        default => '-',
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('comparisonType.label_ar')
                    ->label('نوع المقارنة')->toggleable(),

                Tables\Columns\TextColumn::make('amount_rule_label')
                    ->label('شرط المبلغ')
                    ->state(fn ($record) => $record->amount_rule_label),

                Tables\Columns\TextColumn::make('currencyRel.currencie_name')
                    ->label('العملة')
                    ->formatStateUsing(fn ($state, $record) => $record->all_currencies ? '— كافة العملات —' : ($state ?: '-'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('waGroup.display_name')
                    ->label('المجموعة')
                    ->formatStateUsing(fn ($state, $record) => $record->all_accounts ? '— كافة المجموعات —' : ($record->waGroup?->display_name ?? '-'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\IconColumn::make('all_accounts')->label('كافة المجموعات')->boolean(),
                Tables\Columns\IconColumn::make('all_currencies')->label('كافة العملات')->boolean(),

                Tables\Columns\TextColumn::make('original_party')->label('الجهة الأصلية')->toggleable(),
                Tables\Columns\TextColumn::make('alternate_party')->label('الجهة البديلة')->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->label('أُنشئ')->dateTime()->sortable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTblTargats::route('/'),
        ];
    }
}
