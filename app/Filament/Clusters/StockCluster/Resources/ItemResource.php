<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\ItemResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\ItemResource\RelationManagers;
use App\Models\Items\Item;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;


class ItemResource extends Resource
{
    protected static ?string $model = Item::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;

    protected static ?int $navigationSort =33 ;

    public static function getNavigationLabel(): string
    {
        return trans('stock.item.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('stock.item.label');
    }

    public static function getLabel(): string
    {
        return trans('stock.item.single');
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
                ->required()
                ->label(__("stock.item.name"))
                ->maxLength(191),
                Forms\Components\Select::make('category_id')
                ->relationship('category', 'name')
                ->label(__("stock.item.category"))
                ->required(),
                Forms\Components\Select::make('metric_id')
                    ->relationship('metric', 'name')
                    ->label(__("stock.item.metric"))
                    ->required(),
                Forms\Components\Select::make('item_type')
                ->options(fn()=>[1=>__("stock.item.typeProduct"),2=>__("stock.item.typeService")])
                ->label(__("stock.item.type"))
                    ->default(1),
              
                Forms\Components\TextInput::make('cost')
                    ->numeric()
                    ->label(__("stock.item.cost"))
                    ->default(0.00)
                   
                    ,
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->label(__("stock.item.price"))
                    ->default(0.00)
                 ,
               
                    Forms\Components\Select::make('tax_id')
                    ->relationship('tax', 'name')
                    ->placeholder(__('stock.item.notax')) 

                    ->label(__("stock.item.tax"))
                 //   ->required()
                    ,
                    
                  
                    Forms\Components\TextInput::make('code')
                    ->label(__("stock.item.code"))
                    ,
                    Forms\Components\Textarea::make('description')
                    ->label(__("stock.item.discription"))
                    ->columnSpanFull(),
                 SpatieMediaLibraryFileUpload::make('image')
                 ->collection(fn($get)=>$get("category_id"))->disk('public')
                 ->label(__("stock.item.image"))
                 ->columnSpanFull(),
                   
            ])
            //->columns(3)
            ;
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
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('category.name')
                ->label(__("stock.item.category"))
                    ->numeric()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('user_id')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('metric.name')
                    ->label(__("stock.item.name"))
                    ->sortable(),
                Tables\Columns\TextColumn::make('inventory_type')
                    ->label(__("stock.item.type"))
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                ->label(__("stock.item.name"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('cost')
                ->label(__("stock.item.cost"))
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                ->label(__("stock.item.price"))
                    ->money()
                    ->sortable(),
                    SpatieMediaLibraryImageColumn::make('image')->collection(fn($record)=>$record->category_id)->disk('public')
                    ->label(__("stock.item.image")),

                Tables\Columns\TextColumn::make('tax.name')
                ->label(__("stock.item.tax"))
                                    ->sortable()
                                    ,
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
            'index' => Pages\ManageInventories::route('/'),
        ];
    }
}
