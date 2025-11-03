<?php

namespace App\Filament\Clusters\TravelCluster\Resources;

use App\Filament\Clusters\TravelCluster;
use App\Filament\Clusters\TravelCluster\Resources\TripsResource\Pages;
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

class TripsResource extends Resource
{
    use ImageTrait;
    protected static ?string $model = newTrip::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $cluster = TravelCluster::class;
    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return trans('travel.cluster.navgroup');
    }

    public static function getNavigationLabel(): string
    {
        return trans('travel.trips.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('travel.trips.label');
    }

    public static function getLabel(): string
    {
        return trans('travel.trips.single');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                Grid::make(2)->schema([
                    Select::make('departure_city_id')
                        ->label(trans('travel.trips.resource.Departure_City'))
                        ->options(Citys::where('entity_id', Auth::user()->currentTeam->id)->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->placeholder('اختر مدينة الانطلاق'),

                    Select::make('destination_city_id')
                        ->label(trans('travel.trips.resource.Destination_City'))
                        ->options(Citys::where('entity_id', Auth::user()->currentTeam->id)->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->placeholder('اختر مدينة الوصول'),
                ]),

                Grid::make(3)->schema([
                    DateTimePicker::make('departure_time')
                        ->required()
                        ->label(trans('travel.trips.resource.Departure_time'))
                        ->withoutSeconds()
                        ->displayFormat('d/m/Y H:i'),

                    DateTimePicker::make('arrival_time')
                        ->required()
                        ->label(trans('travel.trips.resource.Arrival_time'))
                        ->withoutSeconds()
                        ->displayFormat('d/m/Y H:i'),

                    TextInput::make('waiting_time')
                        ->label(trans('travel.trips.resource.witing_time'))
                        ->numeric()
                        ->default(60)
                        ->required()
                        ->suffix('دقيقة'),
                ]),

                Grid::make(3)->schema([
                    Select::make('transportation_type')
                        ->label(trans('travel.trips.resource.Transportation_type'))
                        ->options([
                            'bus' => 'حافلة',
                            'vip' => 'VIP',
                            'plane' => 'طائرة',
                            'train' => 'قطار',
                        ])
                        ->required()
                        ->placeholder('اختر نوع النقل'),

                    TextInput::make('price')
                        ->label(trans('travel.trips.resource.Price'))
                        ->numeric()
                        ->required()
                        ->minValue(0)
                        ->placeholder('0.00'),

                    Select::make('currency')
                        ->label(trans('travel.trips.resource.Currency'))
                        ->options([
                            'USD' => 'دولار أمريكي',
                            'EUR' => 'يورو',
                            'GBP' => 'جنيه إسترليني',
                            'SAR' => 'ريال سعودي',
                            'YER' => 'ريال يمني',
                        ])
                        ->required()
                        ->default('USD'),
                ]),

                Grid::make(1)->schema([
                    Toggle::make('is_active')
                        ->label(trans('travel.trips.resource.Active'))
                        ->default(true),
                ])
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('departureCity.name')
                    ->label(trans('travel.trips.resource.Departure_City'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('destinationCity.name')
                    ->label(trans('travel.trips.resource.Destination_City'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('departure_time')
                    ->dateTime('d/m/Y H:i')
                    ->label(trans('travel.trips.resource.Departure_time'))
                    ->sortable(),

                TextColumn::make('arrival_time')
                    ->dateTime('d/m/Y H:i')
                    ->label(trans('travel.trips.resource.Arrival_time'))
                    ->sortable(),

                BadgeColumn::make('transportation_type')
                    ->label(trans('travel.trips.resource.Transportation_type'))
                    ->colors([
                        'primary' => 'bus',
                        'warning' => 'plane',
                        'success' => 'vip',
                        'info' => 'train',
                    ]),

                TextColumn::make('price')
                    ->money(fn($record) => $record->currency)
                    ->label(trans('travel.trips.resource.Price'))
                    ->sortable()
                    ->weight('bold'),

                IconColumn::make('is_active')
                    ->label(trans('travel.trips.resource.Active'))
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('transportation_type')
                    ->label(trans('travel.trips.resource.Transportation_type'))
                    ->options([
                        'bus' => 'حافلة',
                        'vip' => 'VIP',
                        'plane' => 'طائرة',
                        'train' => 'قطار',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(trans('travel.trips.resource.Active')),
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
            'index' => Pages\ListTrips::route('/'),
            'create' => Pages\CreateTrips::route('/create'),
            'edit' => Pages\EditTrips::route('/{record}/edit'),
        ];
    }
}
