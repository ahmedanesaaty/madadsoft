<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\EmployeeRoleResource\Pages;
use App\Models\EmployeeRole;
use App\Enums\SystemModule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmployeeRoleResource extends Resource
{
    protected static ?string $model = EmployeeRole::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    
    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('employee.role.group');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false; // مخفي من السايد بار
    }

    public static function getNavigationLabel(): string
    {
        return __('employee.role.navigation');
    }

    public static function getPluralLabel(): ?string
    {
        return __('employee.role.label');
    }

    public static function getLabel(): ?string
    {
        return __('employee.role.single');
    }

    public static function getEloquentQuery(): Builder
    {
        $tenant = filament()->getTenant();
        
        return parent::getEloquentQuery()
            ->where('entity_id', $tenant->id)
            ->with(['entity']);
    }

    public static function form(Form $form): Form
    {
        $tenant = filament()->getTenant();
        
        // Get active modules for this entity
        $activeModules = $tenant->activeModules()
            ->get()
            ->mapWithKeys(function ($moduleRequest) {
                try {
                    $module = $moduleRequest->module; // This is already a SystemModule enum
                    return [$module->value => $module->getLabel()];
                } catch (\Exception $e) {
                    return [];
                }
            })
            ->toArray();

        return $form
            ->schema([
                Forms\Components\Section::make(__('employee.role.title.create'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('employee.role.fields.name'))
                            ->required()
                            ->unique(ignoreRecord: true, modifyRuleUsing: function ($rule) use ($tenant) {
                                return $rule->where('entity_id', $tenant->id);
                            })
                            ->maxLength(255)
                            ->alphaDash()
                            ->helperText('مثال: accounting_manager'),

                        Forms\Components\TextInput::make('display_name')
                            ->label(__('employee.role.fields.display_name'))
                            ->required()
                            ->maxLength(255)
                            ->helperText('مثال: مدير المحاسبة'),

                        Forms\Components\Select::make('module')
                            ->label(__('employee.role.fields.module'))
                            ->required()
                            ->options($activeModules)
                            ->native(false)
                            ->searchable()
                            ->helperText(__('employee.role.messages.select_module_first')),

                        Forms\Components\Textarea::make('description')
                            ->label(__('employee.role.fields.description'))
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Section::make(__('employee.role.fields.permissions'))
                            ->schema([
                                Forms\Components\Toggle::make('permissions.view')
                                    ->label(__('employee.role.permissions.view'))
                                    ->default(false)
                                    ->inline(false),

                                Forms\Components\Toggle::make('permissions.create')
                                    ->label(__('employee.role.permissions.create'))
                                    ->default(false)
                                    ->inline(false),

                                Forms\Components\Toggle::make('permissions.edit')
                                    ->label(__('employee.role.permissions.edit'))
                                    ->default(false)
                                    ->inline(false),

                                Forms\Components\Toggle::make('permissions.delete')
                                    ->label(__('employee.role.permissions.delete'))
                                    ->default(false)
                                    ->inline(false),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label(__('employee.role.fields.is_active'))
                            ->default(true)
                            ->inline(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('display_name')
                    ->label(__('employee.role.fields.display_name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('employee.role.fields.name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('module_label')
                    ->label(__('employee.role.fields.module'))
                    ->badge()
                    ->color('primary')
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderBy('module', $direction);
                    }),

                Tables\Columns\TextColumn::make('permissions_summary')
                    ->label(__('employee.role.fields.permissions'))
                    ->badge()
                    ->separator(' ')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('employees_count')
                    ->label(__('employee.role.fields.employees_count'))
                    ->counts('employees')
                    ->badge()
                    ->color('success'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label(__('employee.role.fields.is_active'))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('employee.employee.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('module')
                    ->label(__('employee.role.filters.module'))
                    ->options(function () {
                        $tenant = filament()->getTenant();
                        return $tenant->activeModules()
                            ->get()
                            ->mapWithKeys(function ($moduleRequest) {
                                try {
                                    $module = $moduleRequest->module;
                                    return [$module->value => $module->getLabel()];
                                } catch (\Exception $e) {
                                    return [];
                                }
                            })
                            ->toArray();
                    }),

                Tables\Filters\SelectFilter::make('is_active')
                    ->label(__('employee.role.filters.is_active'))
                    ->options([
                        true => __('employee.role.filters.active'),
                        false => __('employee.role.filters.inactive'),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployeeRoles::route('/'),
            'create' => Pages\CreateEmployeeRole::route('/create'),
            'edit' => Pages\EditEmployeeRole::route('/{record}/edit'),
        ];
    }
}

