<?php

namespace App\Filament\App\Resources;

use App\Enums\SystemModule;
use App\Filament\App\Resources\ModuleRequestResource\Pages;
use App\Models\ModuleRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class ModuleRequestResource extends Resource
{
    protected static ?string $model = ModuleRequest::class;

    // ▼ التغيير الوحيد المطلوب لوضعها تحت "الترخيص"
    protected static ?string $navigationGroup = '🔑 الترخيص • 👥 إدارة الموظفين • ';
    protected static ?string $navigationLabel = 'طلبات الترخيص';
    protected static ?int $navigationSort = 2;
    // ▲

    protected static ?string $navigationIcon = 'heroicon-o-document-plus';
    protected static ?string $modelLabel = 'طلب نظام';
    protected static ?string $pluralModelLabel = 'طلبات الأنظمة';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('entity_id', filament()->getTenant()->id);
    }

    public static function getNavigationBadge(): ?string
    {
        $tenant = filament()->getTenant();
        if (!$tenant) return null;

        $cacheKey = 'nav_badge:module_requests:tenant:' . $tenant->id . ':pending_count';
        $count = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($tenant) {
            return ModuleRequest::where('entity_id', $tenant->id)
                ->where('status', 'pending')
                ->count();
        });

        return (string) $count;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('module')
                    ->label('النظام المطلوب')
                    ->options(function () {
                        $tenant = filament()->getTenant();
                        if (!$tenant) return [];

                        $requestedModules = ModuleRequest::where('entity_id', $tenant->id)
                            ->whereIn('status', ['pending', 'approved'])
                            ->pluck('module')
                            ->toArray();

                        return collect(SystemModule::cases())
                            ->filter(fn($module) => !in_array($module->value, $requestedModules))
                            ->mapWithKeys(fn($module) => [
                                $module->value => $module->getLabel() . ' - ' . $module->getDescription()
                            ]);
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabled(fn ($record) => $record && $record->status !== 'denied'),

                Forms\Components\Textarea::make('reason')
                    ->label('سبب الطلب')
                    ->placeholder('اذكر سبب حاجتك لهذا النظام...')
                    ->rows(4)
                    ->maxLength(1000)
                    ->disabled(fn ($record) => $record && $record->status !== 'denied'),

                Forms\Components\Placeholder::make('status_info')
                    ->label('حالة الطلب')
                    ->content(function ($record) {
                        if (!$record) return 'طلب جديد';

                        $content = match($record->status) {
                            'pending' => '⏳ قيد المراجعة من قبل الإدارة',
                            'approved' => '✅ مقبول ومفعّل',
                            'denied' => '❌ مرفوض - يمكنك تعديل الطلب وإعادة الإرسال',
                        };

                        if ($record->status === 'approved' && $record->expires_at) {
                            $content .= "\n📅 ينتهي في: " . $record->expires_at->format('Y-m-d');
                            if ($record->remaining_days !== null) {
                                $content .= "\n⏰ متبقي: " . $record->remaining_days . " يوم";
                            }
                        }

                        if ($record->admin_notes) {
                            $content .= "\n💬 ملاحظات الإدارة: " . $record->admin_notes;
                        }

                        return $content;
                    })
                    ->visible(fn ($record) => $record !== null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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

                TextColumn::make('expires_at')
                    ->label('ينتهي في')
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
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->status === 'denied'),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn ($records) => $records && $records->every(fn($record) => $record->status === 'denied')),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد طلبات')
            ->emptyStateDescription('ابدأ بطلب ترخيص لأحد الأنظمة المتاحة')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('طلب نظام جديد')
                    ->icon('heroicon-m-plus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListModuleRequests::route('/'),
            'create' => Pages\CreateModuleRequest::route('/create'),
            'view'   => Pages\ViewModuleRequest::route('/{record}'),
            'edit'   => Pages\EditModuleRequest::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        $tenant = filament()->getTenant();
        if (!$tenant) return false;

        $requestedModules = ModuleRequest::where('entity_id', $tenant->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('module')
            ->toArray();

        $availableModules = collect(SystemModule::cases())
            ->filter(fn($module) => !in_array($module->value, $requestedModules))
            ->count();

        return $availableModules > 0;
    }
}
