<?php

// namespace App\Filament\Resources\Clusters\Trips\Resources;

// use App\Filament\Resources\Clusters\Trips;
// use App\Filament\Clusters\Trips\Resources\TripsPriceResource\Pages;
// use App\Filament\Clusters\Trips\Resources\TripsPriceResource\RelationManagers;
// use App\Models\Trips\Citys;
// use App\Models\Trips\TripPrice;
// use Filament\Forms;
// use Filament\Forms\Form;
// use Filament\Resources\Resource;
// use Filament\Tables;
// use Filament\Tables\Table;
// use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\SoftDeletingScope;

// class TripsPriceResource extends Resource
// {
//     protected static ?string $model = TripPrice::class;

//     protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

//     protected static ?string $cluster = Trips::class;

//     public static function form(Form $form): Form
//     {
//         return $form->schema([
//             Forms\Components\Card::make()->schema([
//                 Forms\Components\Select::make('departure_city_id')
//                     ->label('Departure City')
//                     ->options(Citys::where('is_active', true)->pluck('name', 'id'))
//                     ->required()
//                     ->searchable(),

//                 Forms\Components\Select::make('destination_city_id')
//                     ->label('Destination City')
//                     ->options(Citys::where('is_active', true)->pluck('name', 'id'))
//                     ->required()
//                     ->searchable(),

//                 Forms\Components\Select::make('transportation_type')
//                     ->options([
//                         'plane' => 'Plane',
//                         'bus' => 'Bus',
//                         'car' => 'Car',
//                     ])
//                     ->required(),

//                 Forms\Components\Grid::make(2)->schema([
//                     Forms\Components\TextInput::make('price')
//                         ->required()
//                         ->numeric()
//                         ->prefix('$'),

//                     Forms\Components\Select::make('currency')
//                         ->options([
//                             'USD' => 'US Dollar',
//                             'EUR' => 'Euro',
//                             'GBP' => 'British Pound',
//                         ])
//                         ->required()
//                         ->default('USD'),
//                 ]),

//                 Forms\Components\TextInput::make('duration_hours')
//                     ->label('Duration (hours)')
//                     ->required()
//                     ->numeric()
//                     ->step(0.5),

//                 Forms\Components\Toggle::make('is_active')
//                     ->label('Active')
//                     ->default(true),

//                 Forms\Components\Textarea::make('notes')
//                     ->maxLength(65535)
//                     ->columnSpan('full'),
//             ])
//         ]);
//     }

//     public static function table(Table $table): Table
//     {
//         return $table
//             ->columns([
//                 Tables\Columns\TextColumn::make('departureCity.name')
//                     ->label('From')
//                     ->searchable()
//                     ->sortable(),

//                 Tables\Columns\TextColumn::make('destinationCity.name')
//                     ->label('To')
//                     ->searchable()
//                     ->sortable(),

//                 Tables\Columns\BadgeColumn::make('transportation_type')
//                     ->colors([
//                         'primary' => 'plane',
//                         'success' => 'bus',
//                         'warning' => 'car',
//                     ]),

//                 Tables\Columns\TextColumn::make('price')
//                     ->money(fn ($record) => $record->currency)
//                     ->sortable(),

//                 Tables\Columns\TextColumn::make('duration_hours')
//                     ->label('Duration (hrs)')
//                     ->sortable(),

//                 Tables\Columns\IconColumn::make('is_active')
//                     ->boolean()
//                     ->sortable(),
//             ])
//             ->filters([
//                 Tables\Filters\SelectFilter::make('departure_city_id')
//                     ->label('Departure City')
//                     ->options(Citys::pluck('name', 'id')),

//                 Tables\Filters\SelectFilter::make('destination_city_id')
//                     ->label('Destination City')
//                     ->options(Citys::pluck('name', 'id')),

//                 Tables\Filters\SelectFilter::make('transportation_type')
//                     ->options([
//                         'plane' => 'Plane',
//                         'bus' => 'Bus',
//                         'car' => 'Car',
//                     ]),
//             ])
//             ->actions([
//                 Tables\Actions\EditAction::make(),
//                 Tables\Actions\DeleteAction::make(),
//             ])
//             ->bulkActions([
//                 Tables\Actions\DeleteBulkAction::make(),
//             ]);
//     }
//     public static function getRelations(): array
//     {
//         return [
//             //
//         ];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => Pages\ListTripsPrices::route('/'),
//             // 'create' => Pages\CreateTripsPrice::route('/create'),
//             'edit' => Pages\EditTripsPrice::route('/{record}/edit'),
//         ];
//     }
// }
