<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewTripResource\Pages;
// \\NewTripResource\Pages;
use App\Models\Trips\Citys;
use App\Models\Trips\newTrip;
use App\Traits\ImageTrait;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class NewTripResource extends Resource
{
    use ImageTrait;
    protected static ?string $model = newTrip::class;
    protected static ?string $navigationGroup = 'إدارة الرحلات';
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'الرحلات';
    protected static ?string $modelLabel = 'رحلة';
    protected static ?string $pluralModelLabel = 'الرحلات';
    protected static ?int $navigationSort = 10;
    public static function getNavigationGroup(): ?string
    {
        return 'إدارة الرحلات';
    }
    public static function getNavigationLabel(): string
    {
        return trans('trips.trips.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('trips.trips.label');
    }

    public static function getLabel(): string
    {
        return trans('trips.trips.single');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                // Forms\Components\Select::make('company_id')
                //     ->label('Company')
                //     ->options(Company::pluck('name', 'id'))
                //     ->required()
                //     ->searchable(),


                Grid::make(2)->schema([
                    Select::make('departure_city_id')
                        ->label('Departure City')
                        ->options(Citys::where('entity_id',Auth::user()->currentTeam->id)->pluck('name', 'id'))
                        ->required()
                        ->label(__("trips.trips.resource.Departure_City"))
                        ->searchable(),

                    Select::make('destination_city_id')
                        ->label(__("trips.trips.resource.Destination_City"))
                        // ->options(Citys::pluck('name', 'id'))
                        ->options(Citys::where('entity_id',Auth::user()->currentTeam->id)->pluck('name', 'id'))

                        ->required()
                        ->searchable(),
                ]),

                Grid::make(3)->schema([

                    DateTimePicker::make('arrival_time')
                        ->required()
                        ->label(__("trips.trips.resource.Arrival_time"))
                        ->withoutSeconds(),

                    TextInput::make('waiting_time')
                        ->label(__("trips.trips.resource.witing_time"))
                        ->numeric()
                        ->default(60)
                        ->required(),

                    DateTimePicker::make('departure_time')
                        ->required()
                        ->label(__("trips.trips.resource.Departure_time"))
                        ->withoutSeconds(),

                ]),

                Grid::make(3)->schema([
                    Select::make('transportation_type')
                        ->label(__("trips.trips.resource.Transportation_type"))
                        ->options([
                            'bus' => 'Bus',
                            // 'car' => 'Car',
                            'vip' => 'VIP',
                        ])
                        ->required(),
                    TextInput::make('price')
                        ->label(__("trips.trips.resource.Price"))
                        ->numeric()
                        ->required()
                        ->prefix('$')
                        ->minValue(0),

                    Select::make('currency')
                        ->label(__("trips.trips.resource.Currency"))
                        ->options([
                            'USD' => 'US Dollar',
                            'EUR' => 'Euro',
                            'GBP' => 'British Pound',
                            'SAR' => 'Saudi Riyal',
                            'YER' => 'Yemeni Rial',
                        ])
                        ->required()
                        ->default('USD'),
                    // Forms\Components\TextInput::make('available_seats')
                    //     ->label(__("trips.trips.resource.Available_seats"))
                    //     ->numeric()
                    //     ->required()
                    //     ->minValue(1),
                ]),
                Grid::make(3)->schema([
                    Toggle::make('is_active')
                        ->label(__("trips.trips.resource.Active"))
                        ->label('Active')
                        ->default(true),
                ])
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('entity.name')
                    ->searchable()
                    ->label(__("trips.city.resource.country"))
                    ->sortable(),

                TextColumn::make('departureCity.name')
                    ->label(__("trips.trips.resource.Departure_City"))
                    // ->label('From')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('destinationCity.name')
                    ->label(__("trips.trips.resource.Destination_City"))
                    // ->label('To')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('departure_time')
                    ->dateTime()
                    ->label(__("trips.trips.resource.Departure_time"))
                    ->sortable(),

                // TextColumn::make('arrival_time')
                //     ->label(__("trips.trips.resource.Arrival_time"))
                //     ->dateTime()
                //     ->sortable(),

                BadgeColumn::make('transportation_type')
                    ->label(__("trips.trips.resource.Transportation_type"))
                    ->colors([
                        'primary' => 'bus',
                        'warning' => 'car',
                        'success' => 'vip',

                    ]),

                TextColumn::make('price')
                    ->money(fn($record) => $record->currency)
                    ->label(__("trips.trips.resource.Price"))
                    ->sortable(),

                // TextColumn::make('available_seats')
                //     ->label(__("trips.trips.resource.Available_seats"))
                //     ->sortable(),

                IconColumn::make('is_active')
                    ->label(__("trips.trips.resource.Active"))
                    ->boolean()
                    ->sortable(),


            ])
            ->filters([
                Tables\Filters\SelectFilter::make('entity')
                    ->label(__("trips.city.resource.country"))

                    ->relationship('entity', 'name'),

                Tables\Filters\SelectFilter::make('transportation_type')
                    ->label(__("trips.trips.resource.Transportation_type"))

                    ->options([
                        'bus' => 'Bus',
                        'car' => 'Car',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(__("trips.trips.resource.Active"))
                // ->label('Active'),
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
            'index' => Pages\ListNewTrips::route('/'),
            // 'create' => Pages\CreateNewTrip::route('/create'),
            'edit' => Pages\EditNewTrip::route('/{record}/edit'),
        ];
    }
}
