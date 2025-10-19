<?php

namespace App\Filament\Resources;

use App\Filament\Resources;
use App\Filament\Resources\TripBookingResource\Pages;
use App\Filament\Resources\TripBookingResource\RelationManagers;
use App\Models\Trips\TripBooking;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TripBookingResource extends Resource
{
    protected static ?string $model = TripBooking::class;

    protected static ?string $navigationGroup = 'إدارة الرحلات';
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationLabel = 'حجوزات الرحلات';
    protected static ?string $modelLabel = 'حجز رحلة';
    protected static ?string $pluralModelLabel = 'حجوزات الرحلات';
    protected static ?int $navigationSort = 9;
    // protected static ?string $cluster = Trips::class;

    public static function getNavigationGroup(): ?string
    {
        return 'إدارة الرحلات';
    }
    public static function getNavigationLabel(): string
    {
        return trans('trips.trips_booking.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('trips.trips_booking.label');
    }

    public static function getLabel(): string
    {
        return trans('trips.trips.single');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('booking_number')
                    ->required()
                    ->label(__("trips.trips_booking.resource.Currency"))
                    ->maxLength(191),
                TextInput::make('passenger_name')
                    ->required()
                    ->label(__("trips.trips_booking.resource.passenger_name"))
                    ->maxLength(191),
                TextInput::make('passport_number')
                    ->label(__("trips.trips_booking.resource.passport_number"))
                    ->required()
                    ->maxLength(191),
                TextInput::make('phone_number')
                    ->label(__("trips.trips_booking.resource.phone"))
                    ->tel()
                    ->required()
                    ->maxLength(191),
                    // $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');

                    Select::make('status')
                    ->label(__("trips.trips_booking.resource.status"))
                        ->options([
                            'pending' => 'Pending',
                            'confirmed' => 'confirmed',
                            'cancelled' => 'cancelled',
                        ])
                        ->required(),
                // TextInput::make('status')
                //     ->label(__("trips.trips_booking.resource.status"))
                //     ->required(),
                TextInput::make('total_price')
                    ->label(__("trips.trips_booking.resource.Price"))
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->label(__("trips.trips_booking.resource.Currency"))
                    ->required()
                    ->maxLength(3),
                TextInput::make('trip_id')
                    ->label(__("trips.trips_booking.resource.trip_id"))
                    // ->relationship('trip', 'trip_id')
                    ->required()
                    ->numeric(),
                TextInput::make('user_id')
                    ->label(__("trips.trips_booking.resource.user_name"))
                    // ->relationship('user', 'name')
                    ->required()
                    ->numeric(),
                Forms\Components\FileUpload::make('pass_photo')
                    // ->required()
                    ->label(' صورة  الجواز')
                    ->image()
                    ->directory('uploads/trips')
                    // ->resize(70)
                    ->reactive(),

                    Forms\Components\FileUpload::make('transfer_photo')
                    // ->required()
                    ->nullable()
                    ->label(' سند الحوالة  ')
                    ->image()
                    ->directory('uploads/trips')
                    // ->resize(70)
                    ->reactive(),
                DateTimePicker::make('birth_date')
                    ->required()
                    ->label(__("trips.trips.resource.Departure_time"))
                    ->withoutSeconds(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_number')
                    ->label(__("trips.trips_booking.resource.booking_number"))
                    ->searchable(),

                TextColumn::make('passenger_name')
                    ->label(__("trips.trips_booking.resource.passenger_name"))
                    ->searchable(),

                TextColumn::make('passport_number')
                    ->label(__("trips.trips_booking.resource.passport_number"))
                    ->searchable(),

                TextColumn::make('phone_number')
                    ->label(__("trips.trips_booking.resource.phone"))
                    ->searchable(),

                TextColumn::make('status')
                    ->label(__("trips.trips_booking.resource.status"))
                    ->colors([
                        'warning' => 'cancelled',
                        'success' => 'confirmed',
                        'primary' => 'pending',
                    ]),
                    // pending', 'confirmed', 'cancelled
                TextColumn::make('total_price')
                    ->label(__("trips.trips_booking.resource.Price"))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('currency')
                    ->label(__("trips.trips_booking.resource.Currency"))
                    ->searchable(),


                Tables\Columns\ImageColumn::make('pass_photo')
                // ->url(fn($record) => asset('storage/uploads/images/' . $record->images))
                ->width(50)
                ->height(50)
                ->circular()
                ->label(__("  صورة الجواز")),

                Tables\Columns\ImageColumn::make('transfer_photo')
                // ->url(fn($record) => asset('storage/uploads/images/' . $record->images))
                ->width(50)
                ->height(50)

                ->circular()
                ->label(__(" سند الحوله")),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('trip.id')
                    ->label(__("trips.trips_booking.resource.trip_id"))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label(__("trips.trips_booking.resource.user_name"))
                    // ->relationship('user', 'name')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('birth_date')
                    ->label(__("trips.trips_booking.resource.birth_date"))
                    // ->relationship('user', 'name')
                    ->dateTime()
                    ->sortable(),


            ])
            ->filters([
                //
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
            'index' => Pages\ListTripBookings::route('/'),
            // 'create' => Pages\CreateTripBooking::route('/create'),
            'edit' => Pages\EditTripBooking::route('/{record}/edit'),
        ];
    }
}
