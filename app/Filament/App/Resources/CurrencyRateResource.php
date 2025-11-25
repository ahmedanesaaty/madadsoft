<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\CurrencyRateResource\Pages;
use App\Models\CurrencyRate;
use App\Models\Currency;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\SystemModule;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CurrencyRateResource extends Resource
{
    protected static ?string $model = CurrencyRate::class;

   protected static ?string $navigationGroup = '💬 تهيئة رسائل العامة';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'مصارفة أسعار العملات';
    protected static ?string $pluralLabel     = 'مصارفة أسعار العملات';
    protected static ?string $modelLabel      = 'سعر صرف عملة';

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
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) {
                        $component->state((int) $tenantId);
                    }
                }),

            Forms\Components\Grid::make(12)->schema([

                Forms\Components\Select::make('currency_id')
                    ->label('اسم العملة')
                    ->placeholder('— اختر العملة —')
                    ->options(function () use ($tenantId) {
                        if (!$tenantId) return [];
                        return Currency::query()
                            ->where('entity_id', (int) $tenantId)
                            ->orderBy('currencie_name')
                            ->pluck('currencie_name', 'id')
                            ->toArray();
                    })
                    ->searchable()
                    ->required()
                    ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                        if (!$tenantId) return [];
                        return Currency::query()
                            ->where('entity_id', (int) $tenantId)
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
                        $name = trim((string)($data['currencie_name'] ?? ''));
                        if ($name === '') {
                            throw ValidationException::withMessages([
                                'currencie_name' => 'الاسم بالعربي مطلوب.',
                            ]);
                        }
                        if (!$tenantId) {
                            throw ValidationException::withMessages([
                                'currencie_name' => 'لا يوجد كيان نشط.',
                            ]);
                        }

                        return DB::transaction(function () use ($tenantId, $name) {
                            $id = Currency::where('entity_id', (int) $tenantId)
                                ->where('currencie_name', $name)
                                ->value('id');

                            if ($id) return (int) $id;

                            $currency = Currency::create([
                                'entity_id'      => (int) $tenantId,
                                'currencie_name' => $name,
                            ]);

                            return (int) $currency->getKey();
                        });
                    })
                    ->columnSpan(8),

                Forms\Components\TextInput::make('rate')
                    ->label('سعر صرف العملة')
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
                Tables\Columns\TextColumn::make('currency.currencie_name')
                    ->label('اسم العملة')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('rate')
                    ->label('سعر الصرف')
                    ->state(fn ($record) => static::formatAmount($record->rate))
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل')->modalHeading('تعديل سعر صرف'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ])
            ->paginated([25, 50, 100]);
    }

    /**
     * ⚡ إزالة الأصفار بعد الفاصلة عند العرض فقط
     */
    protected static function formatAmount($value): string
    {
        if ($value === null || $value === '') return '';

        $str = (string)$value;

        if (str_contains($str, '.')) {
            $str = rtrim(rtrim($str, '0'), '.');
        }

        return $str;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCurrencyRates::route('/'),
        ];
    }
}
