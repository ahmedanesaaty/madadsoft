<?php

namespace App\Filament\Resources;

use App\Filament\Resources;
use App\Filament\Resources\CitysResource\Pages;
use App\Models\Trips\Citys;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CitysResource extends Resource
{
    protected static ?string $model = Citys::class;

    protected static ?string $navigationGroup = 'إدارة الرحلات';
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationLabel = 'المدن';
    protected static ?string $modelLabel = 'مدينة';
    protected static ?string $pluralModelLabel = 'المدن';
    protected static ?int $navigationSort = 11;
    // protected static ?string $cluster = Trips::class;
    // protected static ?string $navigationGroup = 'Transportation';

    public static function getNavigationLabel(): string
    {
        return trans('trips.city.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('trips.city.label');
    }

    public static function getLabel(): string
    {
        return trans('trips.city.single');
    }


    public static function getNavigationGroup(): ?string
    {
        return 'إدارة الرحلات';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label(__("trips.city.resource.name")),


                TextInput::make('country')
                    ->required()
                    ->label(__("trips.city.resource.country"))
                    ->maxLength(255),

                // Grid::make(2)->schema([
                //     TextInput::make('latitude')
                //         ->numeric(),
                //         // ->maxLength(255),

                //     TextInput::make('longitude')
                //         ->numeric(),
                //         // ->maxLength(255),
                // ]),

                // TextInput::make('image_url')
                //     ->label('City Image URL')
                //     ->url()
                //     ->maxLength(255),

                Textarea::make('description')
                    ->maxLength(65535)
                    ->label(__("trips.city.resource.desc"))
                    ->columnSpan('full'),

                Toggle::make('is_active')
                ->label(__("trips.city.resource.active"))
                    ->label('Active')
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
                    ->label(__("trips.city.resource.name"))
                    ->sortable(),

                Tables\Columns\TextColumn::make('country')
                ->label(__("trips.city.resource.country"))
                    ->searchable()
                    ->sortable(),

                // Tables\Columns\ImageColumn::make('image_url')
                //     ->label('Image'),

                Tables\Columns\IconColumn::make('is_active')
                ->label(__("trips.city.resource.active"))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country')
                ->label(__("trips.city.resource.country")),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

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
            'index' => Pages\ListCitys::route('/'),
            // 'create' => Pages\CreateCitys::route('/create'),
            'edit' => Pages\EditCitys::route('/{record}/edit'),
        ];
    }
}
