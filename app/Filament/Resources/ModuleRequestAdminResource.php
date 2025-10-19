<?php

namespace App\Filament\Resources;

use App\Enums\SystemModule;
use App\Filament\Resources\ModuleRequestAdminResource\Pages;
use App\Models\ModuleRequest;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ModuleRequestAdminResource extends Resource
{
    protected static ?string $model = ModuleRequest::class;
    protected static ?string $navigationGroup = 'إدارة الطلبات';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'طلبات الشركات';
    protected static ?string $modelLabel = 'طلب شركة';
    protected static ?string $pluralModelLabel = 'طلبات الشركات';
    protected static ?int $navigationSort = 1;
    protected static bool $isScopedToTenant = false;

    public static function getNavigationBadge(): ?string
    {
        return (string) ModuleRequest::where('status', 'pending')->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('entity.name')
                    ->label('اسم الشركة')
                    ->disabled(),

                Forms\Components\Select::make('module')
                    ->label('النظام المطلوب')
                    ->options(collect(SystemModule::cases())->mapWithKeys(fn($module) => [
                        $module->value => $module->getLabel()
                    ]))
                    ->disabled(),

                Forms\Components\Textarea::make('reason')
                    ->label('سبب الطلب')
                    ->disabled()
                    ->rows(3),

                Forms\Components\Select::make('status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'denied' => 'مرفوض',
                    ])
                    ->required(),

                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\DateTimePicker::make('starts_at')
                        ->label('تاريخ البدء')
                        ->seconds(false)
                        ->visible(fn ($get) => $get('status') === 'approved'),

                    Forms\Components\Select::make('duration')
                        ->label('المدة')
                        ->options([
                            '1d' => 'يوم واحد',
                            '7d' => 'أسبوع',
                            '1m' => 'شهر',
                            '3m' => '3 أشهر',
                            '6m' => '6 أشهر',
                            '1y' => 'سنة',
                            'unlimited' => 'غير محدود',
                        ])
                        ->visible(fn ($get) => $get('status') === 'approved')
                        ->afterStateUpdated(function ($state, $set, $get) {
                            if (!$state || $state === 'unlimited') {
                                $set('expires_at', null);
                                return;
                            }
                            
                            $startsAt = $get('starts_at') ? \Carbon\Carbon::parse($get('starts_at')) : now();
                            
                            $expiresAt = match($state) {
                                '1d' => $startsAt->clone()->addDay(),
                                '7d' => $startsAt->clone()->addDays(7),
                                '1m' => $startsAt->clone()->addMonth(),
                                '3m' => $startsAt->clone()->addMonths(3),
                                '6m' => $startsAt->clone()->addMonths(6),
                                '1y' => $startsAt->clone()->addYear(),
                                default => null,
                            };
                            
                            $set('expires_at', $expiresAt?->format('Y-m-d H:i:s'));
                        }),
                ]),

                Forms\Components\DateTimePicker::make('expires_at')
                    ->label('تاريخ الانتهاء')
                    ->seconds(false)
                    ->visible(fn ($get) => $get('status') === 'approved'),

                Forms\Components\Textarea::make('admin_notes')
                    ->label('ملاحظات الإدارة')
                    ->placeholder('أضف ملاحظات أو تعليمات...')
                    ->rows(3),

                Forms\Components\Select::make('approved_by')
                    ->label('موافق من قبل')
                    ->relationship('approvedBy', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn ($get) => $get('status') === 'approved'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('entity.name')
                    ->label('الشركة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('module')
                    ->label('النظام')
                    ->formatStateUsing(fn ($state) => is_string($state) ? SystemModule::from($state)->getLabel() : $state->getLabel())
                    ->badge()
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'denied',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'pending' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'denied' => 'مرفوض',
                    }),

                TextColumn::make('starts_at')
                    ->label('يبدأ')
                    ->date('Y-m-d')
                    ->placeholder('فوري')
                    ->visible(fn ($record) => $record && $record->status === 'approved'),

                TextColumn::make('expires_at')
                    ->label('ينتهي')
                    ->date('Y-m-d')
                    ->placeholder('غير محدد')
                    ->visible(fn ($record) => $record && $record->status === 'approved'),

                TextColumn::make('remaining_days')
                    ->label('المتبقي')
                    ->formatStateUsing(function ($record) {
                        if (!$record->remaining_days) return 'منتهي/غير محدد';
                        return $record->remaining_days . ' يوم';
                    })
                    ->color(fn ($record) => 
                        !$record->remaining_days ? 'gray' : 
                        ($record->remaining_days < 7 ? 'danger' : 'success')
                    )
                    ->visible(fn ($record) => $record && $record->status === 'approved'),

                TextColumn::make('approvedBy.name')
                    ->label('موافق من قبل')
                    ->placeholder('غير محدد')
                    ->visible(fn ($record) => $record && $record->status === 'approved'),

                TextColumn::make('created_at')
                    ->label('تاريخ الطلب')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'denied' => 'مرفوض',
                    ]),
                Tables\Filters\SelectFilter::make('module')
                    ->label('النظام')
                    ->options(collect(SystemModule::cases())->mapWithKeys(fn($module) => [
                        $module->value => $module->getLabel()
                    ])),
            ])
            ->actions([
                Action::make('quickApprove')
                    ->label('موافقة سريعة')
                    ->color('success')
                    ->icon('heroicon-m-check')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->form([
                        Forms\Components\Select::make('duration')
                            ->label('المدة')
                            ->options([
                                '1m' => 'شهر',
                                '3m' => '3 أشهر',
                                '6m' => '6 أشهر',
                                '1y' => 'سنة',
                                'unlimited' => 'غير محدود',
                            ])
                            ->default('1y')
                            ->required(),
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('ملاحظات')
                            ->rows(2),
                    ])
                    ->action(function (array $data, ModuleRequest $record) {
                        DB::transaction(function () use ($data, $record) {
                            $startsAt = now();
                            $expiresAt = match($data['duration']) {
                                '1m' => $startsAt->clone()->addMonth(),
                                '3m' => $startsAt->clone()->addMonths(3),
                                '6m' => $startsAt->clone()->addMonths(6),
                                '1y' => $startsAt->clone()->addYear(),
                                'unlimited' => null,
                                default => $startsAt->clone()->addYear(),
                            };

                            $record->update([
                                'status' => 'approved',
                                'starts_at' => $startsAt,
                                'expires_at' => $expiresAt,
                                'admin_notes' => $data['admin_notes'] ?? null,
                                'approved_by' => auth()->id(),
                            ]);
                        });
                    }),

                Action::make('quickDeny')
                    ->label('رفض')
                    ->color('danger')
                    ->icon('heroicon-m-x-mark')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('سبب الرفض')
                            ->required()
                            ->rows(2),
                    ])
                    ->action(function (array $data, ModuleRequest $record) {
                        $record->update([
                            'status' => 'denied',
                            'admin_notes' => $data['admin_notes'],
                        ]);
                    }),

                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListModuleRequestAdmins::route('/'),
            'create' => Pages\CreateModuleRequestAdmin::route('/create'),
            'view' => Pages\ViewModuleRequestAdmin::route('/{record}'),
            'edit' => Pages\EditModuleRequestAdmin::route('/{record}/edit'),
        ];
    }
}
