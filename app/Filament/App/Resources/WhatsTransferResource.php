<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\WhatsTransferResource\Pages;
use App\Models\Whatsapp\WhatsTransfer;
use App\Models\EntityEmployee; // ✅ للفلترة في الـSelect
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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule; // ✅ للتحقق من انتماء الموظف لنفس الكيان

class WhatsTransferResource extends Resource
{
    protected static ?string $model = WhatsTransfer::class;
    protected static ?string $navigationGroup = 'حوالات العملاء واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?int    $navigationSort  = 1;

    /** قياس موحّد لكل النوافذ ليتطابق مع نافذة زر الإضافة */
    private const MODAL_WIDTH = '7xl';

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function getNavigationLabel(): string { return __('whats.transfer.navigation') ?: 'حوالات واتس'; }
    public static function getPluralLabel(): string      { return __('whats.transfer.label') ?: 'حوالات العملاء'; }
    public static function getLabel(): string            { return __('whats.transfer.single') ?: 'حوالة عميل'; }

    /** شارة القائمة: عدد الحوالات مع لون مميز */
    public static function getNavigationBadge(): ?string
    {
        $tenantId = optional(filament()->getTenant())->id;

        $count = WhatsTransfer::query()
            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
            ->count();

        return (string) $count;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id; // ✅ لاستخدامه بقواعد التحقق

        return $form->schema([
            TextInput::make('entity_id')
                ->hidden()
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) {
                    if (!$state) {
                        $component->state(optional(filament()->getTenant())->id);
                    }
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
                            ->columnSpan(6),

                        TextInput::make('alt_target')
                            ->label('الجهة البديلة')
                            ->maxLength(191)
                            ->nullable()
                            ->dehydrated(fn ($state) => filled($state))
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

                        // ✅ الكومبو: الموظف المُسجِّل (يحفظ employee_id)
                        FormSelect::make('employee_id')
                            ->label('الموظف المُسجِّل')
                            ->relationship(
                                name: 'employee',
                                titleAttribute: 'employee_name',
                                modifyQueryUsing: function (Builder $query) use ($tenantId) {
                                    if ($tenantId) {
                                        $query->where('entity_id', $tenantId)->where('active', true);
                                    } else {
                                        $query->whereRaw('1=0');
                                    }
                                }
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->placeholder('اختر الموظف')
                            ->required()
                            ->rules([
                                Rule::exists('entity_employees', 'id')->where(function ($q) use ($tenantId) {
                                    if ($tenantId) {
                                        $q->where('entity_id', $tenantId)->where('active', true);
                                    }
                                }),
                            ])
                            ->validationMessages([
                                'required' => 'يرجى اختيار الموظف الذي سجّل الحوالة.',
                                'exists'   => 'الموظف المختار غير تابع للكيان الحالي أو غير مُفعل.',
                            ])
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
            ->striped()
            ->defaultSort('created_at', 'desc')   // الأحدث أولاً
            ->paginated([25, 50, 100])
            ->columns([
                TextColumn::make('from_contact')->label('اسم حساب الواتس')->searchable()->limit(25),
                TextColumn::make('whats_account')->label('رقم الواتس')->searchable()->copyable()->limit(15),
                TextColumn::make('amount')->label('المبلغ')->sortable()->alignRight()
                    ->formatStateUsing(fn ($state) => is_numeric($state) ? number_format((float) $state, 3) : (string) $state),
                TextColumn::make('currency')->label('العملة')->searchable()->limit(10),
                TextColumn::make('sender_name')->label('اسم المرسل')->searchable()->limit(25),
                TextColumn::make('sender_mobile')->label('رقم المرسل')->searchable()->copyable()->limit(15),
                TextColumn::make('rec_name')->label('اسم المستلم')->searchable()->limit(25),
                TextColumn::make('rec_mobile')->label('رقم المستلم')->searchable()->copyable()->limit(15),
                TextColumn::make('target')->label('الجهة')->searchable()->limit(25),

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
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        0 => 'لم يتم مرجعتها',
                        1 => 'تم مرجعتها',
                        2 => 'ملغية',
                        default => '-',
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

                TextColumn::make('reference_number')->label('الرقم المرجعي')->searchable()->copyable()->limit(20),
                TextColumn::make('org_msg')->label('الرسالة الأصلية')->limit(60),
                TextColumn::make('alt_target')->label('الجهة البديلة')->searchable()->limit(25),
                TextColumn::make('robot_result_message')
                    ->label('النتيجة')
                    ->formatStateUsing(fn ($state) => is_string($state) ? preg_replace('/\s+/', ' ', trim($state)) : $state)
                    ->wrap(false)->lineClamp(1)->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->tooltip(fn ($record) => $record?->robot_result_message)->limit(50),

                // ✅ اسم الموظف قبل التاريخ
                TextColumn::make('employee.employee_name')
                    ->label('الموظف المُسجِّل')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('created_at')->label(__('whats.transfer.created_at'))->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('updated_at')->label(__('whats.transfer.updated_at'))->dateTime('Y-m-d H:i')->sortable(),
            ])

            // لا headerActions هنا نهائيًا — زر الإضافة يبقى زر واحد من صفحة ManageWhatsTransfers.
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalWidth(self::MODAL_WIDTH)
                    ->modalHeading('عرض حوالة')
                    ->modalCancelActionLabel('إغلاق'),

                Tables\Actions\EditAction::make()
                    ->modalWidth(self::MODAL_WIDTH)
                    ->modalHeading('تعديل حوالة')
                    ->modalSubmitActionLabel('حفظ')
                    ->modalCancelActionLabel('إغلاق'),

                Tables\Actions\DeleteAction::make()
                    ->modalWidth('md')
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد الحذف')
                    ->modalDescription('هل تريد حذف هذه الحوالة؟')
                    ->modalSubmitActionLabel('حذف')
                    ->modalCancelActionLabel('إلغاء'),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalWidth('md')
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
        // ✅ تحميل علاقة employee لتفادي N+1
        return parent::getEloquentQuery()->with('employee');
    }
}
