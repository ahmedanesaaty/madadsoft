<?php
// app/Filament/App/Resources/TblCurrencySmsResource.php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\TblCurrencySmsResource\Pages;
use App\Models\TblCurrencySms;
use App\Models\TblAccount;
use App\Models\Currency;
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

class TblCurrencySmsResource extends Resource
{
    protected static ?string $model = TblCurrencySms::class;

    protected static ?string $navigationGroup = '💬 تهيئة رسائل العامة';
    protected static ?string $navigationIcon  = 'heroicon-o-sparkles';
    protected static ?string $navigationLabel = 'إدارة عمولات المبلغ ';
    protected static ?string $pluralLabel     = 'إدارة عمولات المبلغ ';
    protected static ?string $modelLabel      = 'عمولة مبلغ ';

    protected static ?string $tenantOwnershipRelationshipName = 'entity';
    protected static ?string $tenantRelationshipName          = 'tblCurrencySms';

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

            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (! $state && $tenantId) {
                        $component->state($tenantId);
                    }
                }),

            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Toggle::make('all_accounts')
                    ->label('كافة الحسابات')
                    ->inline(false)
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(function (bool $state, callable $set, Get $get) {
                        if ($state) {
                            $set('sms_account_id', 0);
                        } else {
                            if ((int) ($get('sms_account_id') ?? 0) === 0) {
                                $set('sms_account_id', null);
                            }
                        }
                    })
                    ->columnSpan(4),

                Forms\Components\Select::make('transfer_type')
                    ->label('نوع المستند')
                    ->options([
                        1 => 'قبض',
                        2 => 'توريد',
                    ])
                    ->required()
                    ->dehydrated(true)
                    ->rules(['required', 'in:1,2'])
                    ->columnSpan(4),

                Forms\Components\Toggle::make('is_active')
                    ->label('مفعل')
                    ->default(true)
                    ->inline(false)
                    ->columnSpan(4),
            ]),

            // ===== الحسابات من tbl_accounts فقط =====
            Forms\Components\Grid::make(12)->schema([
                Forms\Components\Select::make('sms_account_id')
                    ->label('اسم الحساب')
                    ->placeholder('— اختر الحساب —')
                    ->options(function () use ($tenantId) {
                        return TblAccount::query()
                            ->when($tenantId, fn($q) => $q->where('entity_id', $tenantId))
                            ->orderBy('account_name')
                            ->pluck('account_name', 'id')
                            ->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(fn(Get $get) => ! $get('all_accounts'))
                    ->disabled(fn(Get $get) => (bool) $get('all_accounts'))
                    ->hidden(fn(Get $get) => (bool) $get('all_accounts'))
                    ->dehydrated(true)
                    ->columnSpan(12),
            ]),

            // ===== العملات =====
            Forms\Components\Grid::make(12)->schema([

                Forms\Components\Toggle::make('all_currencies')
                    ->label('كافة العملات')
                    ->inline(false)
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(function (bool $state, callable $set) {
                        if ($state) {
                            // عند اختيار "كافة العملات" نفرّغ الكمبو
                            // الموديل TblCurrencySms::booted هو الذي يحوّلها إلى 0 عند الحفظ
                            $set('currency_id', null);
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
                    ->hidden(fn (Get $get) => (bool) $get('all_currencies')) // يخفي الكمبو عند كافة العملات
                    ->live()
                    ->afterStateHydrated(function (Forms\Components\Select $component, $state, callable $set) {
                        // عند فتح السجل لو القيمة 0 ⇒ نعاملها "كافة العملات"
                        if ((int) $state === 0) {
                            $set('all_currencies', true);
                            $component->state(null);
                        }
                    })
                    ->dehydrated(true)
                    ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                        return Currency::query()
                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                            ->when($search, fn ($q) => $q->where('currencie_name', 'like', "%{$search}%"))
                            ->orderBy('currencie_name')
                            ->limit(50)
                            ->pluck('currencie_name', 'id')
                            ->toArray();
                    })
                    ->getOptionLabelUsing(fn($value) =>
                        Currency::whereKey($value)->value('currencie_name')
                    )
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
                                $id = Currency::where('entity_id', $tenantId)
                                    ->where('currencie_name', $name)
                                    ->value('id');

                                if ($id) return $id;

                                return Currency::create([
                                    'entity_id'      => $tenantId,
                                    'currencie_name' => $name,
                                ])->getKey();
                            });

                        } catch (\Throwable $e) {
                            throw ValidationException::withMessages([
                                'currencie_name' => 'فشل حفظ العملة: '.$e->getMessage(),
                            ]);
                        }
                    })
                    ->columnSpan(9),

            ]),

            // ===== المبالغ =====
            Forms\Components\Grid::make(12)->schema([

                Forms\Components\TextInput::make('amount_min')
                    ->label('المبلغ (من)')
                    ->numeric()
                    ->rules(['required', 'numeric', 'min:0'])
                    ->dehydrated(true)
                    ->columnSpan(4),

                Forms\Components\TextInput::make('amount_max')
                    ->label('المبلغ (إلى)')
                    ->numeric()
                    ->rules(['required', 'numeric', 'min:0'])
                    ->rule(function (Get $get) {
                        return function ($attribute, $value, $fail) use ($get) {
                            $min = $get('amount_min');
                            if (is_numeric($min) && is_numeric($value) && $value < $min) {
                                $fail('يجب أن يكون (إلى) أكبر من أو يساوي (من).');
                            }
                        };
                    })
                    ->dehydrated(true)
                    ->columnSpan(4),

                Forms\Components\TextInput::make('commission_amount')
                    ->label('المقابل (العمولة)')
                    ->numeric()
                    ->rules(['required', 'numeric', 'min:0'])
                    ->dehydrated(true)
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
                    ->formatStateUsing(fn($state, $record) => $record->transfer_type_label)
                    ->sortable(),

                Tables\Columns\TextColumn::make('smsAccount.account_name')
                    ->label('اسم الحساب')
                    ->state(function ($record) {
                        return ($record->all_accounts || (int)$record->sms_account_id === 0)
                            ? '— كافة الحسابات —'
                            : ($record->smsAccount?->account_name ?? '-');
                    })
                    ->searchable(),

                Tables\Columns\TextColumn::make('currencyRel.currencie_name')
                    ->label('عملة المبلغ')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->all_currencies ? '— كافة العملات —' : ($state ?: '-')
                    )
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount_range_label')
                    ->label('مجال المبلغ')
                    ->state(fn ($record) => static::formatAmountRange($record)),

                Tables\Columns\TextColumn::make('commission_amount')
                    ->label('المقابل (العمولة)')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => static::formatAmount($state)),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('مفعل')
                    ->boolean(),

            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل عمولة مبلغ SMS')
                    ->modalWidth('3xl'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ])
            ->paginated([25, 50, 100]);
    }

    protected static function formatAmount($value): string
    {
        if ($value === null || $value === '') return '';

        $str = (string) $value;

        if (str_contains($str, '.')) {
            $str = rtrim(rtrim($str, '0'), '.');
        }

        return $str;
    }

    protected static function formatAmountRange($record): string
    {
        $min = static::formatAmount($record->amount_min);
        $max = static::formatAmount($record->amount_max);

        if ($min === '' && $max === '') return '';

        return $min.' - '.$max;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTblCurrencySms::route('/'),
        ];
    }
}
