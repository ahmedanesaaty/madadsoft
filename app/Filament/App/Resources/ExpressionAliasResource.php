<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\ExpressionAliasResource\Pages;
use App\Models\ExpressionAlias;
use App\Models\Currency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Components\Actions\Action;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExpressionAliasResource extends Resource
{
    protected static ?string $model = ExpressionAlias::class;
     protected static ?string $navigationGroup = '💬 تهيئة رسائل واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-language';
    protected static ?int    $navigationSort  = 3;

    public static function getNavigationLabel(): string { return 'الأسماء البديلة'; }
    public static function getModelLabel(): string      { return 'اسم بديل'; }
    public static function getPluralModelLabel(): string{ return 'الأسماء البديلة'; }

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

    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $form->schema([
            // لضبط entity_id تلقائياً (لا يظهر للمستخدم)
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) $component->state($tenantId);
                }),

            Forms\Components\Select::make('kind')
                ->label('نوع الاسم')
                ->options(['account' => 'حساب', 'currency' => 'عملة', 'target' => 'جهة'])
                ->required()
                ->live()
                ->validationMessages(['required' => 'نوع الاسم مطلوب.']),

            Forms\Components\TextInput::make('original')
                ->label('الاسم الأصلي')
                ->required()
                ->maxLength(255)
                ->validationMessages(['required' => 'الاسم الأصلي مطلوب.']),

            // نحفظ alias تلقائياً باسم العملة عند اختيار kind=currency
            Forms\Components\Hidden::make('alias')
                ->dehydrated(true),

            // الاسم البديل كـ "كمبو" مربوط بجدول العملات + زر إضافة
            Forms\Components\Select::make('currency_id')
                ->label('الاسم البديل (عملة)')
                ->placeholder('— اختر العملة —')
                ->relationship(
                    name: 'currency',
                    titleAttribute: 'currencie_name',
                    modifyQueryUsing: function (Builder $query) use ($tenantId) {
                        $query->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                              ->orderBy('currencie_name');
                    }
                )
                ->searchable()
                ->preload()
                ->live()
                // يظهر ويطلب فقط عند اختيار نوع "عملة"
                ->visible(fn (Get $get) => $get('kind') === 'currency')
                ->required(fn (Get $get) => $get('kind') === 'currency')
                // لا يرسل بالقيم إلا إذا كان kind=currency
                ->dehydrated(fn (Get $get) => $get('kind') === 'currency')
                // تعبئة alias تلقائياً باسم العملة المختارة
                ->afterStateUpdated(function ($state, callable $set) {
                    if (blank($state)) {
                        $set('alias', null);
                        return;
                    }
                    $name = Currency::whereKey($state)->value('currencie_name');
                    $set('alias', $name ?: null);
                })
                // بحث يدوي سريع (اختياري للتحسين)
                ->getSearchResultsUsing(function (string $search) use ($tenantId) {
                    return Currency::query()
                        ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                        ->when($search !== '', fn ($q) => $q->where('currencie_name', 'like', "%{$search}%"))
                        ->orderBy('currencie_name')
                        ->limit(50)
                        ->pluck('currencie_name', 'id')
                        ->toArray();
                })
                ->getOptionLabelUsing(function ($value): ?string {
                    if (blank($value)) return null;
                    return Currency::whereKey($value)->value('currencie_name');
                })
                // إضافة عملة جديدة بسرعة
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
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'currencie_name' => 'الاسم بالعربي مطلوب.',
                        ]);
                    }

                    // إن وجدت لنفس الكيان، استخدمها
                    $existsId = Currency::where('entity_id', $tenantId)
                        ->where('currencie_name', $name)
                        ->value('id');

                    if ($existsId) return $existsId;

                    $cur = Currency::create([
                        'entity_id'      => $tenantId,
                        'currencie_name' => $name,
                    ]);

                    return $cur->getKey();
                })
                ->columnSpanFull(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('kind')
                    ->label('نوع الاسم')
                    ->colors([
                        'primary' => fn (string $state): bool => $state === 'account',
                        'warning' => fn (string $state): bool => $state === 'currency',
                        'success' => fn (string $state): bool => $state === 'target',
                    ])
                    ->formatStateUsing(fn (string $state): string => [
                        'account'  => 'حساب',
                        'currency' => 'عملة',
                        'target'   => 'جهة',
                    ][$state] ?? $state)
                    ->sortable(),

                Tables\Columns\TextColumn::make('original')
                    ->label('الاسم الأصلي')
                    ->searchable()
                    ->sortable(),

                // عرض الاسم البديل من جدول العملات (إن وُجد)
                Tables\Columns\TextColumn::make('currency.currencie_name')
                    ->label('الاسم البديل (عملة)')
                    ->sortable()
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف')->requiresConfirmation(),
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageExpressionAliases::route('/'),
        ];
    }
}
