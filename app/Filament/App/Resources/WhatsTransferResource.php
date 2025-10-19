<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\WhatsTransferResource\Pages;
use App\Models\Whatsapp\WhatsTransfer;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select as FormSelect;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class WhatsTransferResource extends Resource
{
    protected static ?string $model = WhatsTransfer::class;
    protected static ?string $navigationGroup = 'حوالات العملاء واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?int    $navigationSort  = 1;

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

    public static function getNavigationLabel(): string { return __('whats.transfer.navigation') ?: 'حوالات واتس'; }
    public static function getPluralLabel(): string      { return __('whats.transfer.label') ?: 'حوالات العملاء'; }
    public static function getLabel(): string            { return __('whats.transfer.single') ?: 'حوالة عميل'; }

    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $form->schema([
            TextInput::make('entity_id')
                ->hidden()
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) {
                    if (!$state) $component->state(optional(filament()->getTenant())->id);
                })
                ->required(),

            Section::make(trans('whats.transfer.single'))
                ->schema([
                    Grid::make(12)->schema([
                        TextInput::make('amount')
                            ->label(__('whats.transfer.amount'))
                            ->numeric()
                            ->rules(['required','numeric','min:0','regex:/^\d+(\.\d{1,3})?$/'])
                            ->validationMessages([
                                'required' => 'يرجى إدخال المبلغ.',
                                'numeric'  => 'المبلغ يجب أن يكون رقمًا.',
                                'min'      => 'المبلغ لا يمكن أن يكون سالبًا.',
                                'regex'    => 'صيغة المبلغ يجب أن تحتوي حتى 3 منازل عشرية كحد أقصى.',
                            ])
                            ->columnSpan(3),

                        TextInput::make('currency')
                            ->label(__('whats.transfer.currency'))
                            ->required()
                            ->rules(['max:50'])
                            ->maxLength(50)
                            ->validationMessages([
                                'required' => 'يرجى إدخال العملة.',
                                'max'      => 'حقل العملة لا يجب أن يتجاوز 50 حرفًا.',
                            ])
                            ->datalist(function () use ($tenantId) {
                                // تحسين: تقليل عدد النتائج وتحسين الأداء
                                return WhatsTransfer::query()
                                    ->when($tenantId, fn($q) => $q->where('entity_id', $tenantId))
                                    ->whereNotNull('currency')
                                    ->where('currency', '!=', '')
                                    ->distinct()
                                    ->orderBy('currency')
                                    ->limit(50) // تقليل من 200 إلى 50
                                    ->pluck('currency')
                                    ->toArray();
                            })
                            ->columnSpan(3),

                        FormSelect::make('transfer_type')
                            ->label(__('whats.transfer.transferType'))
                            ->options([
                                WhatsTransfer::TYPE_RECEIPT => __('whats.transfer.docType.receipt'),
                                WhatsTransfer::TYPE_DEPOSIT => __('whats.transfer.docType.deposit'),
                            ])
                            ->required()
                            ->validationMessages(['required' => 'يرجى اختيار نوع المستند.'])
                            ->native(false)
                            ->searchable()
                            ->columnSpan(4),

                        Toggle::make('status')
                            ->label(__('whats.transfer.status'))
                            ->inline(false)
                            ->nullable()
                            ->columnSpan(2),
                    ]),

                    Grid::make(12)->schema([
                        TextInput::make('from_contact')
                            ->label('اسم حساب الواتس')
                            ->maxLength(191)
                            ->required()
                            ->validationMessages(['required' => 'يرجى إدخال اسم المُورِّد/المرسل.'])
                            ->datalist(function () use ($tenantId) {
                                // تحسين: تقليل عدد النتائج وتحسين الأداء
                                return WhatsTransfer::query()
                                    ->when($tenantId, fn($q) => $q->where('entity_id', $tenantId))
                                    ->whereNotNull('from_contact')
                                    ->where('from_contact', '!=', '')
                                    ->distinct()
                                    ->orderBy('from_contact')
                                    ->limit(50) // تقليل من 200 إلى 50
                                    ->pluck('from_contact')
                                    ->toArray();
                            })
                            ->columnSpan(6),

                        TextInput::make('whats_account')
                            ->label(__('whats.transfer.whatsAccount'))
                            ->rules(['required','regex:/^\+?\d{6,15}$/'])
                            ->validationMessages([
                                'required' => 'يرجى إدخال رقم واتساب.',
                                'regex'    => 'رقم الواتساب غير صالح. الرجاء إدخال من 6 إلى 15 رقمًا مع رمز الدولة اختياريًا.',
                            ])
                            ->maxLength(191)
                            ->columnSpan(6),
                    ]),

                    Grid::make(12)->schema([
                        TextInput::make('target')
                            ->label(__('whats.transfer.target'))
                            ->maxLength(191)
                            ->required()
                            ->validationMessages(['required' => 'يرجى إدخال الجهة.'])
                            ->datalist(function () use ($tenantId) {
                                // تحسين: تقليل عدد النتائج وتحسين الأداء
                                return WhatsTransfer::query()
                                    ->when($tenantId, fn($q) => $q->where('entity_id', $tenantId))
                                    ->whereNotNull('target')
                                    ->where('target', '!=', '')
                                    ->distinct()
                                    ->orderBy('target')
                                    ->limit(50) // تقليل من 200 إلى 50
                                    ->pluck('target')
                                    ->toArray();
                            })
                            ->columnSpan(6),

                        TextInput::make('alt_target')
                            ->label('الجهة البديلة')
                            ->maxLength(191)
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->datalist(function () use ($tenantId) {
                                // تحسين: تقليل عدد النتائج وتحسين الأداء
                                return WhatsTransfer::query()
                                    ->when($tenantId, fn($q) => $q->where('entity_id', $tenantId))
                                    ->whereNotNull('alt_target')
                                    ->where('alt_target', '!=', '')
                                    ->distinct()
                                    ->orderBy('alt_target')
                                    ->limit(50) // تقليل من 200 إلى 50
                                    ->pluck('alt_target')
                                    ->toArray();
                            })
                            ->columnSpan(6),
                    ]),

                    Grid::make(12)->schema([
                        TextInput::make('sender_name')
                            ->label(__('whats.transfer.senderName'))
                            ->maxLength(191)
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(6),

                        TextInput::make('sender_mobile')
                            ->label('رقم المرسل')
                            ->maxLength(32)
                            ->rules(['nullable','regex:/^\+?\d{6,15}$/'])
                            ->validationMessages([
                                'regex' => 'رقم المرسل غير صالح. الرجاء إدخال من 6 إلى 15 رقمًا.',
                            ])
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(6),
                    ]),

                    Grid::make(12)->schema([
                        TextInput::make('rec_name')
                            ->label('اسم المستلم')
                            ->rules([
                                'required',
                                'regex:/^\s*\S+(?:\s+\S+){3,}\s*$/u',
                            ])
                            ->validationMessages([
                                'required' => 'يرجى إدخال اسم المستلم.',
                                'regex'    => 'اسم المستلم يجب أن يكون رباعياً على الأقل.',
                            ])
                            ->maxLength(191)
                            ->columnSpan(6),

                        TextInput::make('rec_mobile')
                            ->label('رقم المستلم')
                            ->maxLength(32)
                            ->rules(['required','regex:/^\+?\d{6,15}$/'])
                            ->validationMessages([
                                'required' => 'رقم المستلم مطلوب.',
                                'regex'    => 'رقم المستلم غير صالح. الرجاء إدخال من 6 إلى 15 رقمًا.',
                            ])
                            ->columnSpan(6),
                    ]),

                    Grid::make(12)->schema([
                        TextInput::make('city')
                            ->label(__('whats.transfer.city'))
                            ->maxLength(191)
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->datalist(function () use ($tenantId) {
                                // تحسين: تقليل عدد النتائج وتحسين الأداء
                                return WhatsTransfer::query()
                                    ->when($tenantId, fn($q) => $q->where('entity_id', $tenantId))
                                    ->whereNotNull('city')
                                    ->where('city', '!=', '')
                                    ->distinct()
                                    ->orderBy('city')
                                    ->limit(50) // تقليل من 200 إلى 50
                                    ->pluck('city')
                                    ->toArray();
                            })
                            ->columnSpan(4),

                        TextInput::make('note')
                            ->label(__('whats.transfer.note'))
                            ->maxLength(191)
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(4),

                        TextInput::make('org_msg')
                            ->label(__('whats.transfer.orgMsg'))
                            ->maxLength(65535)
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(4),
                    ]),

                    Grid::make(12)->schema([
                        Textarea::make('robot_result_message')
                            ->label('سبب الرفض')
                            ->rows(2)
                            ->maxLength(65535)
                            ->placeholder('سبب الرفض إن وُجد (من الروبوت/المعالج)')
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(12),
                    ]),

                    Grid::make(12)->schema([
                        FormSelect::make('message_type')
                            ->label('مصدر الإرسال')
                            ->options([
                                WhatsTransfer::MSG_WHATSAPP => 'واتساب',
                                WhatsTransfer::MSG_ANDROID  => 'الهاتف SMS',
                                WhatsTransfer::MSG_WINDOWS  => 'ويندوز',
                            ])

                            ->native(false)
                            ->searchable()
                            ->placeholder('اختر المصدر')
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(4),

                        TextInput::make('reference_number')
                            ->label('الرقم المرجعي')
                            ->maxLength(191)
                            ->placeholder('مثال: 2025-ABC-12345')
                            ->columnSpan(4),
                    ]),
                ])
                ->columns(1)
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->striped()
            ->defaultSort('created_at', 'desc') // ترتيب افتراضي محسن
            ->paginated([10, 25, 50, 100]) // خيارات الصفحات
            ->columns([
                TextColumn::make('from_contact')
                    ->label('اسم حساب الواتس')
                    ->searchable()
                    ->toggleable()
                    ->limit(25),
                    
                TextColumn::make('whats_account')
                    ->label('رقم الواتس')
                    ->searchable()
                    ->copyable()
                    ->toggleable()
                    ->limit(15),
                    
                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->sortable()
                    ->alignRight()
                    ->formatStateUsing(fn ($state) => is_numeric($state) ? number_format((float)$state, 3) : (string) $state),
                    
                TextColumn::make('currency')
                    ->label('العملة')
                    ->searchable()
                    ->limit(10),
                    
                TextColumn::make('sender_name')
                    ->label('اسم المرسل')
                    ->searchable()
                    ->toggleable()
                    ->limit(25),
                    
                TextColumn::make('sender_mobile')
                    ->label('رقم المرسل')
                    ->searchable()
                    ->copyable()
                    ->toggleable()
                    ->limit(15),
                    
                TextColumn::make('rec_name')
                    ->label('اسم المستلم')
                    ->searchable()
                    ->toggleable()
                    ->limit(25),
                    
                TextColumn::make('rec_mobile')
                    ->label('رقم المستلم')
                    ->searchable()
                    ->copyable()
                    ->toggleable()
                    ->limit(15),
                    
                TextColumn::make('target')
                    ->label('الجهة')
                    ->searchable()
                    ->toggleable()
                    ->limit(25),

                BadgeColumn::make('transfer_type')
                    ->label('نوع المستند')
                    ->formatStateUsing(fn ($state, $record) => $record?->transfer_type_name ?? '-')
                    ->colors([
                        'success' => fn ($state) => (int) $state === WhatsTransfer::TYPE_RECEIPT,
                        'info'    => fn ($state) => (int) $state === WhatsTransfer::TYPE_DEPOSIT,
                    ])
                    ->icons([
                        'heroicon-o-arrow-down-circle' => fn ($state) => (int) $state === WhatsTransfer::TYPE_RECEIPT,
                        'heroicon-o-arrow-up-circle'   => fn ($state) => (int) $state === WhatsTransfer::TYPE_DEPOSIT,
                    ])
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(function ($state) {
                        return match ((int) $state) {
                            0       => 'لم يتم مرجعتها',
                            1       => 'تم مرجعتها',
                            2       => 'ملغية',
                            default => '-',
                        };
                    })
                    ->colors([
                        'warning' => fn ($state) => (int) $state === 0,
                        'success' => fn ($state) => (int) $state === 1,
                        'danger'  => fn ($state) => (int) $state === 2,
                    ])
                    ->icons([
                        'heroicon-o-exclamation-triangle' => fn ($state) => (int) $state === 0,
                        'heroicon-o-check-badge'          => fn ($state) => (int) $state === 1,
                        'heroicon-o-x-circle'             => fn ($state) => (int) $state === 2,
                    ])
                    ->sortable(),

                BadgeColumn::make('message_type')
                    ->label('مصدر الإرسال')
                    ->formatStateUsing(fn ($state, $record) => $record?->message_type_name ?? '-')
                    ->colors([
                        'success' => fn ($state) => (int) $state === WhatsTransfer::MSG_WHATSAPP,
                        'warning' => fn ($state) => (int) $state === WhatsTransfer::MSG_ANDROID,
                        'gray'    => fn ($state) => (int) $state === WhatsTransfer::MSG_WINDOWS,
                    ])
                    ->icons([
                        'heroicon-o-chat-bubble-left-right' => fn ($state) => (int) $state === WhatsTransfer::MSG_WHATSAPP,
                        'heroicon-o-device-phone-mobile'    => fn ($state) => (int) $state === WhatsTransfer::MSG_ANDROID,
                        'heroicon-o-computer-desktop'       => fn ($state) => (int) $state === WhatsTransfer::MSG_WINDOWS,
                    ])
                    ->sortable(),

                TextColumn::make('reference_number')
                    ->label('الرقم المرجعي')
                    ->searchable()
                    ->copyable()
                    ->toggleable()
                    ->limit(20),

                TextColumn::make('org_msg')
                    ->label('الرسالة الأصلية')
                    ->limit(60)
                    ->toggleable(),
                    
                TextColumn::make('alt_target')
                    ->label('الجهة البديلة')
                    ->searchable()
                    ->toggleable()
                    ->limit(25),

                // ✅ "النتيجة" — سطر واحد، دون التفاف، مع Tooltip للنص الكامل
                TextColumn::make('robot_result_message')
                    ->label('النتيجة')
                    ->formatStateUsing(fn ($state) => is_string($state) ? preg_replace('/\s+/', ' ', trim($state)) : $state)
                    ->wrap(false) // لا يلف على أسطر
                    ->lineClamp(1) // يظهر سطر واحد فقط مع … عند الطول
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->toggleable()
                    ->tooltip(fn ($record) => $record?->robot_result_message)
                    ->limit(50),

                TextColumn::make('created_at')
                    ->label(__('whats.transfer.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                    
                TextColumn::make('updated_at')
                    ->label(__('whats.transfer.updated_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('transfer_type')
                    ->label(__('whats.transfer.transferType'))
                    ->options([
                        WhatsTransfer::TYPE_RECEIPT => __('whats.transfer.docType.receipt'),
                        WhatsTransfer::TYPE_DEPOSIT => __('whats.transfer.docType.deposit'),
                    ]),
                SelectFilter::make('message_type')
                    ->label('مصدر الإرسال')
                    ->options([
                        WhatsTransfer::MSG_WHATSAPP => 'واتساب',
                        WhatsTransfer::MSG_ANDROID  => 'الهاتف SMS',
                        WhatsTransfer::MSG_WINDOWS  => 'ويندوز',
                    ]),
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        0 => 'لم يتم مرجعتها',
                        1 => 'تم مرجعتها',
                        2 => 'ملغية',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_list_pdf')
                    ->label('📄 طباعة القائمة')
                    ->icon('heroicon-o-printer')
                    ->url(fn () => route('whats.transfer.export', request()->query()))
                    ->openUrlInNewTab()
                    ->color('success')
                    ->tooltip('طباعة قائمة الحوالات بتصميم جميل')
                    ->visible(true), // إعادة تفعيل زر الطباعة
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('invoice_pdf')
                    ->label('🧾 طباعة الفاتورة')
                    ->icon('heroicon-o-document-text')
                    ->url(fn (WhatsTransfer $record) => route('whats.transfer.invoice', $record))
                    ->openUrlInNewTab()
                    ->color('info')
                    ->tooltip('طباعة فاتورة الحوالة بتصميم احترافي')
                    ->visible(true), // إعادة تفعيل زر طباعة الفاتورة
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد الحذف')
                    ->modalDescription('هل تريد حذف هذه الحوالة؟')
                    ->modalSubmitActionLabel('حذف')
                    ->modalCancelActionLabel('إلغاء'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('تأكيد الحذف')
                        ->modalDescription('هل تريد حذف الحوالات المحددة؟')
                        ->modalSubmitActionLabel('حذف')
                        ->modalCancelActionLabel('إلغاء'),
                ]),
            ])
            ->emptyStateHeading('لا توجد حوالات واتساب')
            ->emptyStateDescription('لم يتم إدخال أي حوالات واتساب بعد.')
            ->emptyStateIcon('heroicon-o-banknotes');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWhatsTransfers::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $tenantId = optional(filament()->getTenant())->id;
        $query = parent::getEloquentQuery()
            ->select([
                'id', 'entity_id', 'amount', 'currency', 'transfer_type', 'status',
                'from_contact', 'whats_account', 'sender_name', 'sender_mobile',
                'rec_name', 'rec_mobile', 'target', 'alt_target', 'city', 'note',
                'org_msg', 'robot_result_message', 'message_type', 'reference_number',
                'created_at', 'updated_at'
            ])
            ->latest('created_at'); // ترتيب محسن
        
        if ($tenantId) {
            $query->where('entity_id', $tenantId);
        }
        
        return $query;
    }
}
