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

    protected static ?string $navigationGroup = '💬 تهيئة رسائل واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'مصارفة أسعار العملات';
    protected static ?string $pluralLabel     = 'مصارفة أسعار العملات';
    protected static ?string $modelLabel      = 'سعر صرف عملة';

    // نُبقي فقط ملكية التينانت (الفيلمنت سيتولّى سكوب القراءة)
    protected static ?string $tenantOwnershipRelationshipName = 'entity';
    // ⚠️ لا نُعرّف tenantRelationshipName لتجنّب إلزام علاقة على Entity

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
            // نثبّت entity_id من التينانت فقط
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) {
                        $component->state((int) $tenantId);
                    }
                }),

            Forms\Components\Grid::make(12)->schema([
                // ====== كمبو العملات — لهذا الكيان فقط ======
                Forms\Components\Select::make('currency_id')
                    ->label('اسم العملة')
                    ->placeholder('— اختر العملة —')
                    // لا نستخدم relationship هنا حتى نفرض الفلترة يدويًا 100%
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
                    // البحث كذلك مفلتر بالكيان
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
                    // 👇 زر "إضافة عملة" داخل الكمبو — لنفس الكيان فقط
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
                            // لو موجودة بنفس الكيان نرجّع الـID الموجود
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

                // ====== سعر الصرف ======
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCurrencyRates::route('/'),
        ];
    }
}
