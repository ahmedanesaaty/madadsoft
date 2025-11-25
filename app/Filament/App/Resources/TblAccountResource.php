<?php

namespace App\Filament\App\Resources;

use App\Enums\SystemModule;
use App\Filament\App\Resources\TblAccountResource\Pages;
use App\Models\TblAccount;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class TblAccountResource extends Resource
{
    protected static ?string $model = TblAccount::class;

    // مجموعة التنقل
    protected static ?string $navigationGroup = '⚙️ تهيئة الحسابات';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'تهيئة الحسابات';
    protected static ?string $pluralLabel     = 'تهيئة الحسابات';
    protected static ?string $modelLabel      = 'حساب';

    // ملكية التينانت
    protected static ?string $tenantOwnershipRelationshipName = 'entity';

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = Filament::getTenant();
        // نفس منطق SmsAccountResource (غيّر الموديول لو حاب)
        return (bool) $tenant?->hasModuleAccess(SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function canViewAny(): bool
    {
        $tenant = Filament::getTenant();
        return (bool) $tenant?->hasModuleAccess(SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function getEloquentQuery(): Builder
    {
        // بدون شروط إضافية (التينانت handled بواسطة Filament tenancy)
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
                    if (!$state && $tenantId) {
                        $component->state((int) $tenantId);
                    }
                }),

            Forms\Components\Section::make('إضافة/تعديل حساب')
                ->schema([
                    Forms\Components\TextInput::make('account_name')
                        ->label('اسم الحساب')
                        ->required()
                        ->maxLength(191)
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('active')
                        ->label('مُفعّل')
                        ->inline(false)
                        ->default(true)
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
        return $table
            ->columns([
                TextColumn::make('account_name')
                    ->label('اسم الحساب')
                    ->searchable()
                    ->sortable(),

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
                Tables\Filters\TernaryFilter::make('active')
                    ->label('مُفعّل'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل حساب')
                    ->modalWidth('3xl'),

                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('إضافة حساب')
                    ->modalHeading('إضافة حساب جديد')
                    ->modalWidth('3xl'),
            ])
            ->defaultSort('id', 'desc')
            ->paginated([25, 50, 100]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTblAccounts::route('/'),
        ];
    }
}
