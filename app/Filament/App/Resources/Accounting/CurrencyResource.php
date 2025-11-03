<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\CurrencyResource\Pages;
use App\Filament\App\Resources\Accounting\CurrencyResource\RelationManagers;
use App\Models\Accounts\Currency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Clusters\Accounting;

class CurrencyResource extends Resource
{
    protected static ?string $model = Currency::class;
    // protected static ?string $cluster = Accounting::class;
  public static function shouldRegisterNavigation(): bool
    {
        //OR other way to check the role
        return false;
        // return auth()->check() && auth()->user()->hasRole('super_admin');
        // return Filament::auth()->user()->hasRole('super_admin')?? false;
        // ?? false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $navigationGroup = 'Accounting';
    protected static ?string $navigationLabel = 'Currency Setting';
    protected static ?int $navigationSort = 3;
    // protected static ?string $navigationParentItem = 'Accounting';

    public static function getNavigationLabel(): string
    {
        return trans('mada.currency.navigation');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getPluralLabel(): string
    {
        return trans('mada.currency.label');
    }

    public static function getLabel(): string
    {
        return trans('mada.currency.single');
    }
    public function getTitle(): string
    {
        return trans('filament-users::user.resource.title.resource');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
       return    trans('mada.navGroups.settingAccount');
    }
    public static function form(Form $form): Form
    {
       //dd(Currency::query()->toSql());
        return $form
            ->schema([

                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label(__("mada.currency.resource.name"))
                    ->maxLength(50),
                Forms\Components\TextInput::make('currency_code')
                ->label(__("mada.currency.resource.code"))

                    ->required()
                    ->maxLength(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->label(__("mada.currency.resource.name"))

                    ->searchable(),
                Tables\Columns\TextColumn::make('currency_code')
                ->label(__("mada.currency.resource.code"))

                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCurrencies::route('/'),
        ];
    }
}
