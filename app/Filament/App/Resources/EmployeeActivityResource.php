<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\EmployeeActivityResource\Pages;
use App\Models\Employee;
use App\Models\EmployeeActivity;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmployeeActivityResource extends Resource
{
    protected static ?string $model = EmployeeActivity::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    
    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('employee.activity.group');
    }

    public static function getNavigationLabel(): string
    {
        return 'سجل عمليات الموظفين';
    }

    public static function getPluralLabel(): ?string
    {
        return 'سجل العمليات';
    }

    public static function getLabel(): ?string
    {
        return 'عملية';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function getEloquentQuery(): Builder
    {
        $tenant = filament()->getTenant();
        
        return parent::getEloquentQuery()
            ->where('entity_id', $tenant->id)
            ->whereNotNull('employee_id')
            ->with(['employee']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('الموظف')
                    ->default('موظف محذوف')
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('الوصف')
                    ->wrap()
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('event')
                    ->label('نوع العملية')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'created' => 'إنشاء',
                        'updated' => 'تعديل',
                        'deleted' => 'حذف',
                        'restored' => 'استعادة',
                        default => $state ?? 'عملية',
                    })
                    ->color(fn ($state) => match($state) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        'restored' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('subject_type')
                    ->label('النوع')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $parts = explode('\\', $state);
                        return end($parts);
                    })
                    ->badge()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('التاريخ والوقت')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('employee_id')
                    ->label('الموظف')
                    ->relationship('employee', 'name', function (Builder $query) {
                        $tenant = filament()->getTenant();
                        return $query->where('entity_id', $tenant->id);
                    })
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('event')
                    ->label('نوع العملية')
                    ->options([
                        'created' => 'إنشاء',
                        'updated' => 'تعديل',
                        'deleted' => 'حذف',
                        'restored' => 'استعادة',
                    ]),
            ])
            ->actions([])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50, 100]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployeeActivities::route('/'),
        ];
    }
}

