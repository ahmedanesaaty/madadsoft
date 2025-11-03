<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\CurrencyCommissionResource\Pages;
use App\Models\CurrencyCommission;
use App\Models\Currency;
use App\Models\Whatsapp\WhatsGroupLink;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Enums\SystemModule;

class CurrencyCommissionResource extends Resource
{
    protected static ?string $model = CurrencyCommission::class;

    protected static ?string $navigationGroup = '💬 تهيئة رسائل واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-sparkles';
    protected static ?string $navigationLabel = 'إدارة عمولات المبلغ';
    protected static ?string $pluralLabel     = 'إدارة عمولات المبلغ';
    protected static ?string $modelLabel      = 'عمولة مبلغ';

    protected static ?string $tenantOwnershipRelationshipName = 'entity';
    protected static ?string $tenantRelationshipName          = 'currencyCommissions';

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
            // تثبيت الـ Tenant
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) $component->state($tenantId);
                }),

            // ====== المجموعات + النوع + التفعيل ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Toggle::make('all_groups')
                    ->label('كافة المجموعات')
                    ->inline(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            // عند التفعيل: أخفِ الكمبو، ولا ترحّل group_id (الموديل سيحفظ 0)
                            $set('group_id', null);
                            // أخفِ نوع المستند (الموديل سيحفظ 0)
                            $set('transfer_type', 0);
                        }
                    })
                    ->columnSpan(4),

                Forms\Components\Select::make('transfer_type')
                    ->label('نوع المستند')
                    ->options([
                        1 => 'قبض',
                        2 => 'توريد',
                    ])
                    ->required(fn (Get $get) => ! $get('all_groups'))
                    ->disabled(fn (Get $get) => (bool) $get('all_groups'))
                    ->hidden(fn (Get $get) => (bool) $get('all_groups'))
                    ->columnSpan(4),

                Forms\Components\Toggle::make('is_active')
                    ->label('مفعل')
                    ->inline(false)
                    ->columnSpan(4),
            ]),

            // ====== اختيار المجموعة ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('group_id')
                    ->label('اسم المجموعة')
                    ->placeholder('— اختر المجموعة —')
                    ->relationship(
                        name: 'groupRel',
                        titleAttribute: 'group_name',
                        modifyQueryUsing: function (Builder $q) use ($tenantId) {
                            $q->when($tenantId, fn ($qq) => $qq->where('entity_id', $tenantId))
                              ->orderByRaw("COALESCE(NULLIF(display_name,''), group_name)");
                        }
                    )
                    ->preload() // ✅ إصلاح: تحميل مسبق سريع لقائمة المجموعات
                    ->searchable()
                    ->required(fn (Get $get) => ! $get('all_groups'))
                    ->disabled(fn (Get $get) => (bool) $get('all_groups'))
                    ->hidden(fn (Get $get) => (bool) $get('all_groups'))
                    ->dehydrated(fn (Get $get) => ! $get('all_groups'))
                    ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                        // ✅ أسماء واضحة وسريعة عبر COALESCE(display_name, group_name)
                        return WhatsGroupLink::query()
                            ->select([
                                'id',
                                DB::raw("COALESCE(NULLIF(display_name,''), group_name) as label"),
                            ])
                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                            ->when($search, fn ($q) =>
                                $q->where(function($qq) use ($search){
                                    $qq->where('display_name', 'like', "%{$search}%")
                                       ->orWhere('group_name',  'like', "%{$search}%");
                                })
                            )
                            ->orderBy('label')
                            ->limit(50)
                            ->pluck('label', 'id')
                            ->toArray();
                    })
                    ->getOptionLabelUsing(function ($value): ?string {
                        if (blank($value)) return null;
                        $rec = WhatsGroupLink::query()
                            ->select(DB::raw("COALESCE(NULLIF(display_name,''), group_name) as label"))
                            ->whereKey($value)
                            ->first();
                        return $rec?->label;
                    })
                    ->columnSpan(12),
            ]),

            // ====== العملات ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Toggle::make('all_currencies')
                    ->label('كافة العملات')
                    ->inline(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $set('currency_id', null); // لا تُرحَّل؛ الموديل سيحفظ 0
                        }
                    })
                    ->columnSpan(3),

                Forms\Components\Select::make('currency_id')
                    ->label('عملة المبلغ')
                    ->placeholder('— اختر العملة —')
                    ->relationship(
                        name: 'currencyRel',
                        titleAttribute: 'currencie_name',
                        modifyQueryUsing: function (Builder $query) use ($tenantId) {
                            $query->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                                  ->orderBy('currencie_name');
                        }
                    )
                    ->preload()
                    ->searchable()
                    ->required(fn (Get $get) => ! $get('all_currencies'))
                    ->disabled(fn (Get $get) => (bool) $get('all_currencies'))
                    ->dehydrated(fn (Get $get) => ! $get('all_currencies'))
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

                                if ($id) return $id;

                                $currency = Currency::create([
                                    'entity_id'      => $tenantId,
                                    'currencie_name' => $name,
                                ]);

                                return $currency->getKey();
                            });
                        } catch (\Throwable $e) {
                            throw ValidationException::withMessages([
                                'currencie_name' => 'فشل حفظ العملة: '.$e->getMessage(),
                            ]);
                        }
                    })
                    ->columnSpan(9),
            ]),

            // ====== المبالغ ======
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\TextInput::make('amount_min')
                    ->label('المبلغ (من)')
                    ->numeric()
                    ->rules(['required', 'numeric', 'min:0'])
                    ->columnSpan(4),

                Forms\Components\TextInput::make('amount_max')
                    ->label('المبلغ (إلى)')
                    ->numeric()
                    ->rules(['required', 'numeric', 'min:0'])
                    ->rule(function (Get $get) {
                        return function (string $attribute, $value, \Closure $fail) use ($get) {
                            $min = $get('amount_min');
                            $max = $value;
                            if ($min === null || $max === null) return;
                            if (!is_numeric($min) || !is_numeric($max)) return;
                            if ((float)$max < (float)$min) {
                                $fail('يجب أن يكون (إلى) أكبر من أو يساوي (من).');
                            }
                        };
                    })
                    ->columnSpan(4),

                Forms\Components\TextInput::make('commission_amount')
                    ->label('المقابل (العمولة)')
                    ->numeric()
                    ->rules(['required', 'numeric', 'min:0'])
                    ->columnSpan(4),
            ]),
        ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transfer_type')
                    ->label('نوع المستند')
                    ->formatStateUsing(fn ($state, $record) => $record->transfer_type_label)
                    ->sortable(),

                Tables\Columns\TextColumn::make('group_label')
                    ->label('اسم المجموعة')
                    ->state(fn ($record) => $record->group_label),

                Tables\Columns\TextColumn::make('currencyRel.currencie_name')
                    ->label('عملة المبلغ')
                    ->formatStateUsing(fn ($state, $record) => $record->all_currencies ? '— كافة العملات —' : ($state ?: '-'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount_range_label')
                    ->label('مجال المبلغ')
                    ->state(fn ($record) => $record->amount_range_label),

                Tables\Columns\TextColumn::make('commission_amount')
                    ->label('المقابل (العمولة)')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('مفعل')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل عمولة مبلغ')
                    ->modalWidth('3xl'),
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
            'index' => Pages\ManageCurrencyCommissions::route('/'),
        ];
    }
}
