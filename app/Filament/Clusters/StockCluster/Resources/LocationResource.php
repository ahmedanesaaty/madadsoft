<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\LocationResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\LocationResource\RelationManagers;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    protected static ?int $navigationSort =31 ;

    public static function getNavigationLabel(): string
    {
        return trans('stock.location.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.location.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.location.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.stockGroup');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                ->label(__("stock.location.name"))

                    ->required()
                    ->maxLength(191),
                    Forms\Components\Select::make('account_id')
                    ->label(__("stock.location.account"))
                    ->required()
                    ->relationship('account', 'name')
                    ,
                Forms\Components\TextInput::make('discription')
                ->label(__("stock.location.discription"))
                ->columnSpanFull()

                //    ->required()
                    ->maxLength(191),
                // Forms\Components\TextInput::make('belongs_to')
                //     ->maxLength(191),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('name')
                ->label(__("stock.location.name"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('discription')
                ->label(__("stock.location.discription"))
                    ->searchable(),
                // Tables\Columns\TextColumn::make('belongs_to')
                //     ->searchable(),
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
            'index' => Pages\ManageLocations::route('/'),
        ];
    }
}
