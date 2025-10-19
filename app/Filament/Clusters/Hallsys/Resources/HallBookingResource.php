<?php

namespace App\Filament\Clusters\Hallsys\Resources;

use App\Filament\Clusters\Hallsys;
use App\Filament\Clusters\Hallsys\Resources\HallBookingResource\Pages;
use App\Filament\Clusters\Hallsys\Resources\HallBookingResource\RelationManagers;
use App\Models\halls\BookingPrice;
use App\Models\halls\EventType;
use App\Models\halls\Hall;
use App\Models\halls\HallBooking;
use App\Models\halls\Insurance;
use App\Notifications\BookNotifaction;
use Carbon\Carbon;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;

class HallBookingResource extends Resource
{
    protected static ?string $model = HallBooking::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Hall Bookings';
    protected static ?string $cluster = Hallsys::class;
    protected static ?int $navigationSort = 17;

    public static function getNavigationLabel(): string
    {
        return trans('halls.hallBooking.label');
    }

    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('halls.halls.Admin');
    }
    public static function getPluralLabel(): string
    {
        return trans('halls.hallBooking.navigation');
    }

    public static function getLabel(): string
    {
        return trans('halls.hallBooking.single');
    }

    public static function form(Form $form): Form
    {
        $hallId = request()->route('hall_id');
        //    dd($hallId);
        return $form->schema([
            Card::make()->schema([
                Grid::make(3)->schema([
                    //Card::make()->schema([
                    Select::make('hall_id')
                        ->label('Hall')
                        ->options(Hall::query()->pluck('name', 'id'))
                        ->required()
                        ->reactive()
                        ->searchable()
                        ->default($hallId)
                        ->disabled(function () use ($hallId) {
                            return !is_null($hallId);
                        }),

                    Select::make('booking_type')
                        ->label(__('halls.hallBooking.resource.booking_type'))
                        ->options([
                            'normal' => 'عادي',
                            'tables' => 'طاولات',
                        ])
                        ->required(),

                    Select::make('event_type_id')
                        ->label(__('halls.hallBooking.resource.event_type_id'))
                        ->options(EventType::where('hall_id', $hallId)->pluck('type', 'id'))
                        ->required()
                        ->searchable(),

                    //Start Booked Date
                    DateTimePicker::make('booking_date')
                        ->label(__('halls.hallBooking.resource.booking_date'))
                        ->required()
                        ->minDate(now())
                        ->reactive()
                        ->extraAttributes([
                            'class' => 'hall-booking-datepicker'
                        ])
                        ->disabledDates(function (Get $get) {
                            $hallId = $get('hall_id');
                            if (!$hallId) {
                                return [];
                            }
                            return HallBooking::where('hall_id', $hallId)
                                ->where('booking_date', '>=', now())
                                ->pluck('booking_date')
                                ->map(fn($date) => Carbon::parse($date)->format('Y-m-d'))
                                ->toArray();
                        })
                        ->rules([
                            function (Get $get) {
                                return function ($attribute, $value, $fail) use ($get) {
                                    $hallId = $get('hall_id');

                                    if (!$hallId || !$value) {
                                        return;
                                    }

                                    $isBooked = HallBooking::where('hall_id', $hallId)
                                        ->whereDate('booking_date', Carbon::parse($value)->toDateString())
                                        ->exists();
                                    if ($isBooked) {
                                        $fail(__('This date is already booked.'));
                                    }
                                };
                            }
                        ])
                        ->afterStateUpdated(function ($state, callable $set, Get $get) {
                            $hallId = $get('hall_id');
                            if ($hallId && $state) {
                                $bookingPrice = BookingPrice::where('hall_id', $hallId)
                                    ->where('Date', '<=', $state)
                                    ->where(function ($query) use ($state) {
                                        $query->whereNull('to_date')
                                            ->orWhere('to_date', '>=', $state);
                                    })
                                    ->first();

                                if ($bookingPrice) {
                                    $set('amount', $bookingPrice->amountAfterRebate);
                                    $set('currency', $bookingPrice->currency);
                                    $set('remaining_amount', $bookingPrice->amountAfterRebate);
                                }
                            }
                        })
                        ->disabled(fn($get) => !$get('hall_id'))
                        ->hint(fn($get) => !$get('hall_id') ? 'Please select a hall first' : ''),

                        //End Booked Date

                    Grid::make(3)->schema([
                        TextInput::make('amount')
                            ->label(__('halls.hallBooking.resource.amount'))
                            ->required()
                            ->numeric()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, $get) {
                                $advanceAmount = $get('advance_amount') ?? 0;
                                $set('remaining_amount', $state - $advanceAmount);
                            }),

                        Select::make('currency')
                            ->label(__('halls.hallBooking.resource.currency'))
                            ->options([
                                'YER' => 'Yemeni Rial',
                                'USD' => 'US Dollar',
                                'SAR' => 'Saudi Riyal',
                            ])
                            ->required(),

                        TextInput::make('advance_amount')
                            ->label(__('halls.hallBooking.resource.advance_amount'))
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, $get) {
                                $amount = $get('amount') ?? 0;
                                $set('remaining_amount', $amount - $state);
                            }),

                        TextInput::make('remaining_amount')
                            ->label(__('halls.hallBooking.resource.remaining_amount'))
                            ->disabled()
                            ->dehydrated(true) // Important: This ensures the value is saved
                            ->numeric(),


                        Select::make('insurance_type')
                            ->label(__('halls.hallBooking.resource.insurance_type'))
                            ->options(Insurance::where('hall_id', $hallId)->pluck('type', 'id'))
                            ->required()
                            ->searchable(),

                        ]),
                        //TextInput::make('insurance_amount')
                        //     ->required()
                        //     ->numeric(),
                    // ]),



                    Grid::make(3)->schema([
                        TextInput::make('customer_name')
                            ->label(__('halls.hallBooking.resource.customer_name'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_phone')
                            ->label(__('halls.hallBooking.resource.customer_phone'))
                            ->required()
                            ->tel()
                            ->maxLength(255),

                        TextInput::make('payment_reference')
                            ->label(__('halls.hallBooking.resource.payment_reference'))
                            ->maxLength(255),
                    ]),

                    Textarea::make('notes')
                        ->label(__('halls.hallBooking.resource.notes'))
                        ->maxLength(65535)
                        ->columnSpan('full'),

                    Toggle::make('is_approved')
                        // ->label('Approve Booking')
                        ->label('تاكيد الحجز')
                        ->helperText('Only administrators can approve bookings')
                        ->disabled(fn() => !auth()->user()->hasRole('super_admin'))
                        ->reactive()
                        ->afterStateUpdated(function ($state, $record) {
                            if ($state && $record) {
                                $record->notify(new BookNotifaction($record));
                                // Log::info('notifaction  :'.$record);
                            }
                        }),
                    //    Toggle::make('is_approved')
                    //         // ->label(__('halls.hallBooking.resource.i'))
                    //         ->label('Approved')
                    //         ->hidden(fn() => !auth()->user()->can('approve_bookings')),

                ]),
            ])->columns(1)->compact(),
        ]);
    }

    public static function table(Table $table): Table
    {

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_number')
                    ->searchable()
                    ->label(__('halls.hallBooking.resource.Booking_number'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('hall.name')
                    ->label(__('halls.hallBooking.resource.hall_name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('booking_date')
                    ->label(__('halls.hallBooking.resource.booking_date'))
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label(__('halls.hallBooking.resource.customer_name'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('advance_amount')
                    ->label(__('halls.hallBooking.resource.advance_amount'))
                    ->money(fn($record) => $record->currency)
                    ->sortable(),

                Tables\Columns\TextColumn::make('remaining_amount')
                    ->label(__('halls.hallBooking.resource.remaining_amount'))
                    ->money(fn($record) => $record->currency)
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_approved')
                    // ->label(__('halls.hallBooking.resource.'))
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('hall_id')
                    ->label(__('halls.hallBooking.resource.hall_name'))
                    ->options(Hall::query()->pluck('name', 'id')),

                Tables\Filters\SelectFilter::make('event_type_id')
                    ->label(__('halls.hallBooking.resource.event_type_id'))
                    ->options(EventType::query()->pluck('type', 'id')),

                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Approval Status'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\Action::make('is_approved')
                        ->label('تاكيد الحجز')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->visible(fn($record) => !$record->is_approved && auth()->user()->hasRole('super_admin'))
                        ->action(function ($record) {
                            $record->update(['is_approved' => true]);
                            $record->notify(new BookNotifaction($record));
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHallBookings::route('/'),
            'create' => Pages\CreateHallBooking::route('/create/{hall_id}'),
            'edit' => Pages\EditHallBooking::route('/{record}/edit'),
            'view' => Pages\ViewHallBooking::route('/{record}'),
        ];
    }
    // {record}
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        // If user is a hall owner, only show their halls' bookings
        if (auth()->user()->hasRole('hall_owner')) {
            $query->whereHas('hall', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }

        return $query;
    }
}
