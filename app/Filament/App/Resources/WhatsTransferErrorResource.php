<?php

namespace App\Filament\App\Resources;

use App\Enums\SystemModule;
use App\Filament\App\Resources\WhatsTransferErrorResource\Pages;
use App\Models\Whatsapp\WhatsTransferError;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WhatsTransferErrorResource extends Resource
{
    protected static ?string $model = WhatsTransferError::class;

   protected static ?string $navigationGroup = '⚙️ تهيئة الحسابات';
    protected static ?string $navigationIcon  = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationLabel = 'إدارة أخطاء الحوّلات';
    protected static ?string $pluralLabel     = 'أخطاء الحوّلات';
    protected static ?string $modelLabel      = 'خطأ حوالة';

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

    public static function form(Form $form): Form
    {
        $tenantId = optional(Filament::getTenant())->id;

        return $form->schema([
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) {
                        $component->state((int)$tenantId);
                    }
                }),

            Forms\Components\Grid::make(12)->schema([

                Forms\Components\TextInput::make('transfer_id')
                    ->label('رقم العملية (اختياري)')
                    ->numeric()
                    ->minValue(1)
                    ->columnSpan(3),

                Forms\Components\Select::make('message_source')
                    ->label('مصدر الرسالة')
                    ->options([
                        1 => 'واتساب',
                        2 => 'رسالة نصية SMS',
                    ])
                    ->required()
                    ->native(false)
                    ->columnSpan(3),

                Forms\Components\Textarea::make('reject_reason')
                    ->label('سبب الرفض')
                    ->rows(3)
                    ->maxLength(2000)
                    ->columnSpan(6),

                Forms\Components\Textarea::make('original_message')
                    ->label('الرسالة الأصلية')
                    ->rows(14)
                    ->autosize()
                    ->required()
                    ->columnSpan(12),

            ]),
        ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('message_source')
                    ->label('مصدر الرسالة')
                    ->formatStateUsing(fn ($state) => match ((int)$state) {
                        1 => 'واتساب',
                        2 => 'رسالة نصية SMS',
                        default => '-',
                    })
                    ->badge()
                    ->colors([
                        'success' => fn ($state) => (int)$state === 1,
                        'warning' => fn ($state) => (int)$state === 2,
                    ])
                    ->icons([
                        'heroicon-o-chat-bubble-left-right' => fn ($state) => (int)$state === 1,
                        'heroicon-o-device-phone-mobile'    => fn ($state) => (int)$state === 2,
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('reject_reason')
                    ->label('سبب الرفض')
                    ->searchable()
                    ->wrap()
                    ->limit(120),

                Tables\Columns\TextColumn::make('original_message')
                    ->label('الرسالة الأصلية')
                    ->searchable()
                    ->wrap()
                    ->limit(200)
                    ->tooltip(fn ($record) => str($record->original_message)->limit(2000)),

                Tables\Columns\TextColumn::make('transfer_id')
                    ->label('رقم العملية')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإدراج')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])

            /*---------------------------------------
            | 🔥 الفلتر المطلوب (الكمبو فقط)
            ----------------------------------------*/
            ->filters([
                Tables\Filters\SelectFilter::make('message_source')
                    ->label('مصدر الرسالة')
                    ->options([
                        1 => 'واتساب',
                        2 => 'رسالة نصية SMS',
                    ])
                    ->placeholder('كل المصادر'),
            ])

            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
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
            'index' => Pages\ManageWhatsTransferErrors::route('/'),
        ];
    }
}
