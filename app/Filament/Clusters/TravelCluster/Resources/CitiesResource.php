<?php

namespace App\Filament\Clusters\TravelCluster\Resources;

use App\Filament\Clusters\TravelCluster;
use App\Filament\Clusters\TravelCluster\Resources\CitiesResource\Pages;
use App\Models\Trips\Citys;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CitiesResource extends Resource
{
    protected static ?string $model = Citys::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?int $navigationSort = 1;
    protected static ?string $cluster = TravelCluster::class;

    public static function getNavigationGroup(): ?string
    {
        return trans('travel.cluster.navgroup');
    }

    public static function getNavigationLabel(): string
    {
        return trans('travel.cities.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('travel.cities.label');
    }

    public static function getLabel(): string
    {
        return trans('travel.cities.single');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label(trans('travel.cities.resource.name'))
                    ->placeholder('أدخل اسم المدينة'),

                TextInput::make('country')
                    ->required()
                    ->label(trans('travel.cities.resource.country'))
                    ->maxLength(255)
                    ->placeholder('أدخل اسم الدولة'),

                Textarea::make('description')
                    ->maxLength(65535)
                    ->label(trans('travel.cities.resource.desc'))
                    ->placeholder('أدخل وصف المدينة')
                    ->columnSpan('full'),

                Toggle::make('is_active')
                    ->label(trans('travel.cities.resource.active'))
                    ->default(true),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label(trans('travel.cities.resource.name'))
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('country')
                    ->label(trans('travel.cities.resource.country'))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label(trans('travel.cities.resource.active'))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country')
                    ->label(trans('travel.cities.resource.country')),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(trans('travel.cities.resource.active')),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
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
            'index' => Pages\ListCities::route('/'),
            'create' => Pages\CreateCities::route('/create'),
            'edit' => Pages\EditCities::route('/{record}/edit'),
        ];
    }
}
