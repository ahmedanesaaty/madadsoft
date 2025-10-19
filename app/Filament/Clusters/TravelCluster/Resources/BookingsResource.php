<?php

namespace App\Filament\Clusters\TravelCluster\Resources;

use App\Filament\Clusters\TravelCluster;
use App\Filament\Clusters\TravelCluster\Resources\BookingsResource\Pages;
use App\Models\Trips\TripBooking;
use App\Notifications\BookingStatusUpdated;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;

class BookingsResource extends Resource
{
    protected static ?string $model = TripBooking::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?int $navigationSort = 3;
    protected static ?string $cluster = TravelCluster::class;

    public static function getNavigationGroup(): ?string
    {
        return trans('travel.cluster.navgroup');
    }

    public static function getNavigationLabel(): string
    {
        return trans('travel.bookings.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('travel.bookings.label');
    }

    public static function getLabel(): string
    {
        return trans('travel.bookings.single');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Card::make()->schema([
                TextInput::make('booking_number')
                    ->required()
                    ->label(trans('travel.bookings.resource.booking_number'))
                    ->maxLength(191)
                    ->placeholder('رقم الحجز'),

                TextInput::make('passenger_name')
                    ->required()
                    ->label(trans('travel.bookings.resource.passenger_name'))
                    ->maxLength(191)
                    ->placeholder('اسم المسافر'),

                TextInput::make('passport_number')
                    ->label(trans('travel.bookings.resource.passport_number'))
                    ->required()
                    ->maxLength(191)
                    ->placeholder('رقم الهوية/جواز السفر'),

                TextInput::make('phone_number')
                    ->label(trans('travel.bookings.resource.phone'))
                    ->tel()
                    ->required()
                    ->maxLength(191)
                    ->placeholder('رقم الهاتف'),

                Select::make('status')
                    ->label(trans('travel.bookings.resource.status'))
                    ->options([
                        'pending' => 'في الانتظار',
                        'confirmed' => 'مؤكد',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->default('pending'),

                DateTimePicker::make('birth_date')
                    ->required()
                    ->label(trans('travel.bookings.resource.birth_date'))
                    ->withoutSeconds()
                    ->displayFormat('d/m/Y'),

                TextInput::make('total_price')
                    ->label(trans('travel.bookings.resource.Price'))
                    ->required()
                    ->numeric()
                    ->placeholder('0.00'),

                TextInput::make('currency')
                    ->label(trans('travel.bookings.resource.Currency'))
                    ->required()
                    ->maxLength(3)
                    ->placeholder('USD'),

                TextInput::make('trip_id')
                    ->label(trans('travel.bookings.resource.trip_id'))
                    ->required()
                    ->numeric()
                    ->placeholder('رقم الرحلة'),

                TextInput::make('user_id')
                    ->label(trans('travel.bookings.resource.user_name'))
                    ->required()
                    ->numeric()
                    ->placeholder('رقم المستخدم'),

                Forms\Components\FileUpload::make('pass_photo')
                    ->label('صورة الجواز')
                    ->image()
                    ->directory('uploads/trips')
                    ->reactive(),

                Forms\Components\FileUpload::make('transfer_photo')
                    ->nullable()
                    ->label('سند الحوالة')
                    ->image()
                    ->directory('uploads/trips')
                    ->reactive(),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_number')
                    ->label(trans('travel.bookings.resource.booking_number'))
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('passenger_name')
                    ->label(trans('travel.bookings.resource.passenger_name'))
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('passport_number')
                    ->label(trans('travel.bookings.resource.passport_number'))
                    ->searchable(),

                TextColumn::make('phone_number')
                    ->label(trans('travel.bookings.resource.phone'))
                    ->searchable(),

                TextColumn::make('status')
                    ->label(trans('travel.bookings.resource.status'))
                    ->badge()
                    ->colors([
                        'warning' => 'cancelled',
                        'success' => 'confirmed',
                        'primary' => 'pending',
                    ]),

                TextColumn::make('total_price')
                    ->label(trans('travel.bookings.resource.Price'))
                    ->money(fn($record) => $record->currency)
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('currency')
                    ->label(trans('travel.bookings.resource.Currency'))
                    ->searchable(),

                Tables\Columns\ImageColumn::make('pass_photo')
                    ->width(50)
                    ->height(50)
                    ->circular()
                    ->label('صورة الجواز'),

                Tables\Columns\ImageColumn::make('transfer_photo')
                    ->width(50)
                    ->height(50)
                    ->circular()
                    ->label('سند الحوالة'),

                TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('trip.id')
                    ->label(trans('travel.bookings.resource.trip_id'))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label(trans('travel.bookings.resource.user_name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('birth_date')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(trans('travel.bookings.resource.status'))
                    ->options([
                        'pending' => 'في الانتظار',
                        'confirmed' => 'مؤكد',
                        'cancelled' => 'ملغي',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),

                    Action::make('confirm')
                        ->label('تأكيد الحجز')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (TripBooking $record) {
                            $record->update(['status' => 'confirmed']);
                            $record->user->notify(new BookingStatusUpdated($record, 'confirmed'));
                            \Filament\Notifications\Notification::make()
                                ->title('تم تأكيد الحجز')
                                ->success()
                                ->send();
                        })
                        ->hidden(fn (TripBooking $record): bool => $record->status === 'confirmed'),

                    Action::make('cancel')
                        ->label('إلغاء الحجز')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (TripBooking $record) {
                            $record->update(['status' => 'cancelled']);
                            $record->user->notify(new BookingStatusUpdated($record, 'cancelled'));
                            \Filament\Notifications\Notification::make()
                                ->title('تم إلغاء الحجز')
                                ->danger()
                                ->send();
                        })
                        ->hidden(fn (TripBooking $record): bool => $record->status === 'cancelled'),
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
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBookings::route('/create'),
            'edit' => Pages\EditBookings::route('/{record}/edit'),
        ];
    }
}
