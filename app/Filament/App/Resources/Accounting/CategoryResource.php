<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\CategoryResource\Pages;
use App\Filament\App\Resources\Accounting\CategoryResource\RelationManagers;
use App\Models\Accounts\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Clusters\Accounting;
use Illuminate\Support\Facades\Auth;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    public static function shouldRegisterNavigation(): bool
    {
        //OR other way to check the role
        return false;
        // return auth()->check() && auth()->user()->hasRole('super_admin');
        // return Filament::auth()->user()->hasRole('super_admin')?? false;
        // ?? false;
    }
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Accounting';
    // protected static ?string $navigationLabel = 'Accounts Category';
    protected static ?int $navigationSort = 5;
    // protected static ?string $cluster = Accounting::class;

    // protected static ?string $navigationParentItem = 'Accounting';

    public static function getNavigationLabel(): string
    {
        return trans('mada.category.navigation');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getPluralLabel(): string
    {
        return trans('mada.category.label');
    }

    public static function getLabel(): string
    {
        return trans('mada.category.single');
    }
    public function getTitle(): string
    {
        return "";
    }
    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return    trans('mada.navGroups.settingAccount');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\Select::make('entity_id')
                // ->relationship('entity', 'name')
                // ->required(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(300)
                    //  ->columnSpanFull()
                    ->label(__("mada.category.resource.name")),
                Forms\Components\Select::make('category_type')
                    ->label(__("mada.category.resource.type"))
                    ->options(function () {
                        $types = config('ifrs.accounts'); // Assume you have roles defined in your config
                        return collect($types)->map(function ($type) {
                            return trans($type);
                        });
                    })
                    ->required(),
                Forms\Components\Toggle::make('is_debit_limited')
                    ->label(__("mada.category.resource.isDebitLimit"))
                    ->live()
                    ->columnSpanFull()
                    ->default(false),

                Forms\Components\TextInput::make('debit_limit')
                    // ->required()
                    ->visible(fn($get) => $get('is_debit_limited'))
                    ->default(0)
                    //  ->inlineLabel()
                    ->label(__("mada.category.resource.debitLimit"))
                    ->numeric(),
                // Forms\Components\Select::make('debit_limit')
                // ->relationship('entity', 'name')
                // ->required(),

                // Forms\Components\DateTimePicker::make('destroyed_at'),
            ])
            // ->columns(1)
        ;
    }

    public static function table(Table $table): Table
    {
        // dd(\App\Models\Role::query()->toSql(),Auth::guard('accounts')->user()->entity);
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('entity.name')
                //     ->sortable(),
                Tables\Columns\TextColumn::make('category_type')
                    ->label(__("mada.category.resource.type")),
                Tables\Columns\TextColumn::make('name')
                    ->label(__("mada.category.resource.name"))
                    ->searchable(),
                // Tables\Columns\TextColumn::make('destroyed_at')
                //     ->dateTime()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('deleted_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                // ->toggleable(isToggledHiddenByDefault: true)
                ,
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ManageCategories::route('/'),

            // 'index' => Pages\ListCategories::route('/'),
            // 'create' => Pages\CreateCategory::route('/create'),
            // 'view' => Pages\ViewCategory::route('/{record}'),
            // 'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
