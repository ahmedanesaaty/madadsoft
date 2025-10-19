<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use App\Models\EmployeeRole;
use App\Enums\SystemModule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('employee.employee.group');
    }

    public static function getNavigationLabel(): string
    {
        return __('employee.employee.navigation');
    }

    public static function getPluralLabel(): ?string
    {
        return __('employee.employee.label');
    }

    public static function getLabel(): ?string
    {
        return __('employee.employee.single');
    }

    public static function getEloquentQuery(): Builder
    {
        $tenant = filament()->getTenant();
        
        return parent::getEloquentQuery()
            ->where('entity_id', $tenant->id)
            ->with(['entity', 'roles']);
    }

    public static function form(Form $form): Form
    {
        $tenant = filament()->getTenant();
        
        // Get active modules for roles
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
                Forms\Components\Section::make('بيانات الموظف')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('employee.employee.fields.name'))
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('username')
                            ->label(__('employee.employee.fields.username'))
                            ->required()
                            ->unique(ignoreRecord: true, modifyRuleUsing: function ($rule) use ($tenant) {
                                return $rule->where('entity_id', $tenant->id);
                            })
                            ->maxLength(255)
                            ->helperText('يمكن أن يكون رقم أو اسم')
                            ->autocomplete(false),

                        Forms\Components\TextInput::make('password')
                            ->label(__('employee.employee.fields.password'))
                            ->password()
                            ->required(fn ($context) => $context === 'create')
                            ->dehydrated(fn ($state) => filled($state))
                            ->minLength(6)
                            ->maxLength(255)
                            ->revealable()
                            ->autocomplete('new-password'),

                        Forms\Components\Toggle::make('is_active')
                            ->label(__('employee.employee.fields.is_active'))
                            ->default(true)
                            ->inline(false),

                        Forms\Components\Textarea::make('notes')
                            ->label(__('employee.employee.fields.notes'))
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('الأدوار والصلاحيات')
                    ->schema([
                        Forms\Components\Repeater::make('employee_roles')
                            ->label('أدوار الموظف')
                            ->relationship('roles')
                            ->schema([
                                Forms\Components\Select::make('id')
                                    ->label('اختر دور موجود')
                                    ->options(function () use ($tenant) {
                                        return EmployeeRole::where('entity_id', $tenant->id)
                                            ->where('is_active', true)
                                            ->pluck('display_name', 'id');
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                                        if ($state) {
                                            $role = EmployeeRole::find($state);
                                            if ($role) {
                                                $set('display_name', $role->display_name);
                                                $set('module', $role->module);
                                                $set('permissions', $role->permissions);
                                            }
                                        }
                                    }),
                            ])
                            ->columns(1)
                            ->columnSpanFull()
                            ->addActionLabel('إضافة دور'),

                        Forms\Components\Fieldset::make('إنشاء دور جديد')
                            ->schema([
                                Forms\Components\TextInput::make('new_role_name')
                                    ->label('اسم الدور (بالإنجليزية)')
                                    ->helperText('مثال: accounting_manager')
                                    ->alphaDash(),

                                Forms\Components\TextInput::make('new_role_display_name')
                                    ->label('الاسم المعروض')
                                    ->helperText('مثال: مدير المحاسبة'),

                                Forms\Components\Select::make('new_role_module')
                                    ->label('النظام')
                                    ->options($activeModules)
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\Grid::make(4)
                                    ->schema([
                                        Forms\Components\Toggle::make('new_role_permission_view')
                                            ->label('عرض')
                                            ->inline(false),
                                        Forms\Components\Toggle::make('new_role_permission_create')
                                            ->label('إضافة')
                                            ->inline(false),
                                        Forms\Components\Toggle::make('new_role_permission_edit')
                                            ->label('تعديل')
                                            ->inline(false),
                                        Forms\Components\Toggle::make('new_role_permission_delete')
                                            ->label('حذف')
                                            ->inline(false),
                                    ]),

                                Forms\Components\Textarea::make('new_role_description')
                                    ->label('وصف الدور')
                                    ->rows(2),
                            ])
                            ->columnSpanFull()
                            ->visible(fn ($context) => $context === 'create'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('employee.employee.fields.name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('username')
                    ->label(__('employee.employee.fields.username'))
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('roles.display_name')
                    ->label(__('employee.employee.fields.roles'))
                    ->badge()
                    ->separator(',')
                    ->color('primary')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label(__('employee.employee.fields.is_active'))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_login_at')
                    ->label(__('employee.employee.fields.last_login_at'))
                    ->dateTime()
                    ->sortable()
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('employee.employee.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('is_active')
                    ->label(__('employee.employee.filters.is_active'))
                    ->options([
                        true => __('employee.employee.filters.active'),
                        false => __('employee.employee.filters.inactive'),
                    ]),

                Tables\Filters\Filter::make('has_roles')
                    ->label(__('employee.employee.filters.has_roles'))
                    ->query(fn (Builder $query) => $query->has('roles')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                Tables\Actions\Action::make('manage_roles')
                    ->label('إدارة الأدوار')
                    ->icon('heroicon-o-shield-check')
                    ->color('info')
                    ->modalHeading('إدارة أدوار الموظف')
                    ->modalWidth('3xl')
                    ->fillForm(fn (Employee $record): array => [
                        'current_roles' => $record->roles->pluck('id')->toArray(),
                    ])
                    ->form(fn (Employee $record) => [
                        Forms\Components\CheckboxList::make('current_roles')
                            ->label('الأدوار الحالية')
                            ->options(function () use ($record) {
                                $tenant = filament()->getTenant();
                                return EmployeeRole::where('entity_id', $tenant->id)
                                    ->where('is_active', true)
                                    ->pluck('display_name', 'id');
                            })
                            ->columns(2),
                    ])
                    ->action(function (Employee $record, array $data): void {
                        $record->roles()->sync($data['current_roles'] ?? []);
                        
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('تم تحديث الأدوار بنجاح')
                            ->send();
                    }),
                    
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
            'index' => Pages\ListEmployees::route('/'),
        ];
    }
}
