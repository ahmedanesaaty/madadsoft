<?php

namespace App\Filament\App\Clusters\WarehouseCluster\Resources;

use App\Filament\App\Clusters\WarehouseCluster;
use App\Filament\App\Clusters\WarehouseCluster\Resources\ItemResource\Pages;
use App\Models\Items\Item;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $cluster = WarehouseCluster::class;
    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'الأصناف';
    }

    public static function getPluralLabel(): string
    {
        return 'الأصناف';
    }

    public static function getLabel(): string
    {
        return 'صنف';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('اسم الصنف')
                    ->maxLength(191),
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->label('الفئة')
                    ->required(),
                Forms\Components\Select::make('metric_id')
                    ->relationship('metric', 'name')
                    ->label('الوحدة')
                    ->required(),
                Forms\Components\Select::make('item_type')
                    ->options([1 => 'منتج', 2 => 'خدمة'])
                    ->label('نوع الصنف')
                    ->default(1),
                Forms\Components\TextInput::make('cost')
                    ->numeric()
                    ->label('التكلفة')
                    ->default(0.00),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->label('السعر')
                    ->default(0.00),
                Forms\Components\Select::make('tax_id')
                    ->relationship('tax', 'name')
                    ->placeholder('بدون ضريبة')
                    ->label('الضريبة'),
                Forms\Components\TextInput::make('code')
                    ->label('الكود')
                    ->maxLength(191),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الصنف')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('الفئة')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('السعر')
                    ->money('YER')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cost')
                    ->label('التكلفة')
                    ->money('YER')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('item_type')
                    ->label('النوع')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'منتج' : 'خدمة')
                    ->colors([
                        'primary' => 1,
                        'secondary' => 2,
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('item_type')
                    ->label('نوع الصنف')
                    ->options([
                        1 => 'منتج',
                        2 => 'خدمة',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListItems::route('/'),
            'create' => Pages\CreateItem::route('/create'),
            'edit' => Pages\EditItem::route('/{record}/edit'),
        ];
    }
}
