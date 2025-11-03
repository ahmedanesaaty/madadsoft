<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\MetricResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\MetricResource\RelationManagers;
use App\Models\Items\Metric;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MetricResource extends Resource
{
    protected static ?string $model = Metric::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    protected static ?int $navigationSort =32 ;

    public static function getNavigationLabel(): string
    {
        return trans('stock.metric.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.metric.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.metric.single');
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
                // Forms\Components\TextInput::make('user_id')
                //     ->numeric(),
                Forms\Components\TextInput::make('name')
                ->label(__("stock.metric.name"))
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('symbol')
                ->label(__("stock.metric.symbol"))
                    ->required()
                    ->maxLength(191),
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
                // Tables\Columns\TextColumn::make('user_id')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('name')
                ->label(__("stock.metric.name"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('symbol')
                ->label(__("stock.metric.symbol"))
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
            'index' => Pages\ManageMetrics::route('/'),
        ];
    }
}
