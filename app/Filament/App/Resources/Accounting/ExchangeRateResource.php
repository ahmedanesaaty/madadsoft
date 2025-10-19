<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\ExchangeRateResource\Pages;
// use App\Filament\App\Resources\Accounting\ExchangeRateResource\RelationManagers;
use App\Models\Accounts\ExchangeRate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Clusters\Accounting;
use Illuminate\Support\Facades\Auth;

class ExchangeRateResource extends Resource
{
    protected static ?string $model = ExchangeRate::class;
    // protected static ?string $cluster = Accounting::class;


    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $navigationGroup = 'Accounting';
    protected static ?string $navigationLabel = 'Currency Exchange Rate ';
    protected static ?int $navigationSort = 4;
    // protected static ?string $navigationParentItem = 'Accounting';

    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
       return    trans('mada.navGroups.settingAccount');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getNavigationLabel(): string
    {
        return trans('mada.exchange.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('mada.exchange.label');
    }

    public static function getLabel(): string
    {
        return trans('mada.exchange.single');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false; // مخفي من app
    }

    public static function canViewAny(): bool
    {
        return false; // مخفي من app
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\Select::make('entity_id')
                // ->relationship('entity', 'name')
                // ->label(__("mada.currency.resource.name"))
                // ->required(),
                Forms\Components\Select::make('currency_id')
                    ->relationship('currency', 'name')

                    ->label(__("mada.exchange.resource.currency"))
                    ->required(),
                    Forms\Components\TextInput::make('rate')
                    ->label(__("mada.exchange.resource.rate"))
                        ->required()
                        ->numeric()
                        ->default(1.0000),
                //     Forms\Components\TextInput::make('selling')
                // //    ->required()
                //     ->label(__('currency.exchange.selling'))
                //     ->helperText(__('currency.exchange.sellingHelper',['currency'=>Auth::user()->entity->currency->name]))
                //     ->hintColor('danger')
                //     ->numeric()
                //     ->default(1.00),
                // Forms\Components\TextInput::make('buying')
                //   //  ->required()
                //     ->label(__('currency.exchange.buying'))
                //     ->helperText(__('currency.exchange.buyingHelper',['currency'=>Auth::user()->entity->currency->name]))
                //     ->hintColor('danger')

                //     ->numeric()
                //     ->default(1.00),
                    Forms\Components\DatePicker::make('valid_from')
                //    ->required()
                    ->default(date(now()))
                    ->label(__("mada.exchange.resource.from")),

                // Forms\Components\DateTimePicker::make('destroyed_at'),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entity.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency.name')
                ->label(__("mada.exchange.resource.currency"))
                    ->sortable(),
                Tables\Columns\TextColumn::make('valid_from')
                    ->date()
                    ->label(__("mada.exchange.resource.from"))
                    ->sortable(),
                // Tables\Columns\TextColumn::make('valid_to')
                //     ->dateTime()
                //     ->label(__("mada.exchange.resource.to"))
                //     ->sortable(),
                Tables\Columns\TextColumn::make('rate')
                ->label(__("mada.exchange.resource.rate"))
                    ->numeric()
                    ->sortable(),
                    // Tables\Columns\TextColumn::make('selling')
                    // ->label(__('currency.exchange.selling'))
                    //     ->numeric()
                    //     ->sortable(),
                    // Tables\Columns\TextColumn::make('buying')
                    // ->label(__('currency.exchange.buying'))
                    //     ->numeric()
                    //     ->sortable(),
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
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ManageExchangeRate::route('/'),
        ];
    }
}
