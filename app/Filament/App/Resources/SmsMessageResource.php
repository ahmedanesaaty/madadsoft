<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\SmsMessageResource\Pages;
use App\Models\SmsMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Throwable;

class SmsMessageResource extends Resource
{
    protected static ?string $model = SmsMessage::class;

    protected static ?string $navigationGroup = '🟢📲 حوالات العملاء واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-chat-bubble-left-right';
    protected static ?int    $navigationSort  = 4;

    // نفس أسلوب إدارة الجهات: نُعرّف فقط أسماء العلاقات الخاصة بالتيننت
    protected static ?string $tenantOwnershipRelationshipName = 'entity';       // على موديل SmsMessage
    protected static ?string $tenantRelationshipName          = 'smsMessages';  // على موديل Entity

    public static function getNavigationLabel(): string { return 'إدارة رسائل SMS'; }
    public static function getModelLabel(): string      { return 'رسالة SMS'; }
    public static function getPluralModelLabel(): string{ return 'رسائل SMS'; }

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

    // لا نضيف أي فلترة يدوية هنا — نفس أسلوب إدارة الجهات (TblTargatResource)

    /** شارة العدد للكيان الحالي — تختفي لو 0 أو لو الجدول غير موجود */
    public static function getNavigationBadge(): ?string
    {
        try {
            if (! Schema::hasTable('sms_messages')) return null;

            $tenantId = filament()->getTenant()?->id;
            if (! $tenantId) return null;

            $count = static::getModel()::query()
                ->where('entity_id', $tenantId)
                ->count();

            return $count > 0 ? (string) $count : null;
        } catch (Throwable $e) {
            Log::error('SmsMessageResource badge error', [
                'msg'  => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return null;
        }
    }

    public static function getNavigationBadgeColor(): ?string
    {
        try {
            if (! Schema::hasTable('sms_messages')) return null;

            $tenantId = filament()->getTenant()?->id;
            if (! $tenantId) return null;

            $count = static::getModel()::query()
                ->where('entity_id', $tenantId)
                ->count();

            return $count > 0 ? 'success' : null;
        } catch (Throwable $e) {
            Log::error('SmsMessageResource badge-color error', [
                'msg'  => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return null;
        }
    }

    /** النموذج: 3 حقول فقط، وحقن entity_id تلقائياً */
    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $form->schema([
            Forms\Components\Hidden::make('entity_id')
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) use ($tenantId) {
                    if (!$state && $tenantId) {
                        $component->state($tenantId);
                    }
                }),

            Forms\Components\TextInput::make('sender_number')
                ->label('رقم الحساب')
                ->required()
                ->maxLength(32)
                ->validationMessages(['required' => 'الرقم مطلوب.']),

            Forms\Components\Textarea::make('original_message')
                ->label('الرسالة الأصلية')
                ->rows(6)
                ->required()
                ->validationMessages(['required' => 'الرسالة مطلوبة.'])
                ->columnSpanFull(),

            Forms\Components\Toggle::make('active')
                ->label('الحالة (مفعل؟)')
                ->inline(false)
                ->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sender_number')
                    ->label('رقم الحساب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('original_message')
                    ->label('الرسالة الأصلية')
                    ->limit(60)
                    ->wrap()
                    ->searchable(),

                Tables\Columns\IconColumn::make('active')
                    ->label('الحالة')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل رسالة')
                    ->modalWidth('sm'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSmsMessages::route('/'),
        ];
    }
}
