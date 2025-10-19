<?php

namespace App\Filament\Clusters\Clinic_Sys\Resources;
use App\Filament\Clusters\Clinic_Sys;
use App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource\Pages;
use App\Models\clinics\BookingUser;
use App\Models\clinics\Clinic;
use App\Models\clinics\ClinicBooking;
use App\Notifications\BookNotifaction;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BookingUserResource extends Resource
{
    protected static ?string $model = BookingUser::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Patient Bookings';
    protected static ?string $cluster = Clinic_Sys::class;
    protected static ?int $navigationSort = 13;

    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('clinics.clinics.Admin');
    }
    public static function getNavigationLabel(): string
    {
        return trans('clinics.BoookingUser.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('clinics.BoookingUser.navigation');
    }

    public static function getLabel(): string
    {
        return trans('clinics.BoookingUser.single');
    }

    // public static function form(Form $form): Form
    // {
    //     $clinic_idd = request()->route('clinic_id');
    //     return $form->schema([

    //         Card::make()->schema([
    //             Forms\Components\TextInput::make('pation_name')
    //                 ->required()
    //                 // ->label('Patient Name')
    //                 ->label(__('clinics.BoookingUser.resource.pation_name'))
    //                 ->maxLength(255),

    //             Forms\Components\Select::make('booktype')
    //                 ->required()
    //                 ->label(__('clinics.BoookingUser.resource.booktype'))
    //                 ->options([
    //                     'regular' => 'Regular',
    //                     'emergency' => 'Emergency',
    //                     'followup' => 'Follow-up'
    //                 ]),

    //             // $hallId = request()->route('hall_id'); // Get the hall_id from the route
    //             //     return EventType::where('hall_id', $hallId)->pluck('type', 'id');
    //             Forms\Components\Select::make('clinic_id')
    //                 ->required()
    //                 // ->options(Clinic::where('id', request()->route('clinic_id'))->pluck('clinic_name', 'id'))
    //                 ->label(__('clinics.BoookingUser.resource.clinic_name'))
    //                 ->options(Clinic::pluck('clinic_name', 'id'))
    //                 ->searchable()
    //                 ->reactive()
    //                 ->reactive()
    //                 ->live()
    //                 ->searchable()
    //                 ->default($clinic_idd)
    //                 // ->disabled(function () use ($clinic_idd) {
    //                 //     return !is_null($clinic_idd);
    //                 // })
    //                 ->afterStateUpdated(function ($state, callable $set) {
    //                     if ($state) {
    //                         $clinic = Clinic::where('id', $state)->first();

    //                         // $bookings = ClinicBooking::where('clinic_id', request()->route('clinic_id'))
    //                         $bookings = ClinicBooking::where('clinic_id', $clinic->id)
    //                             ->latest()
    //                             ->first();
    //                         Log::info('clinic name:' . $bookings);
    //                         Log::info('amount :' . $bookings?->amount ?? 0);
    //                         if ($bookings->count() > 0) {
    //                             // Get unique rotations
    //                             // $rotations = $bookings->pluck('rotation')->unique();
    //                             $set('amount', $bookings?->amount ?? 0);
    //                             // $set('amount', $clinic?->booking_amount ?? 0)
    //                             // // Log::info('clinic name:'.$rotations->toArray());
    //                             // Log::info('rotations name:'.$rotations);
    //                             // Set doctor name
    //                             $set('doctor_name', $clinic->doctor_name);

    //                             // Get all available shift times
    //                             $shifts = [];
    //                             // foreach ($bookings as $booking) {
    //                             if ($bookings->fromtime && $bookings->to_time) {
    //                                 $shifts[] = [
    //                                     'shift1' => [
    //                                         'from' => $bookings->fromtime,
    //                                         'to' => $bookings->to_time
    //                                     ]
    //                                 ];
    //                             }

    //                             if ($bookings->has_shift_2 && $bookings->shift2_frometime && $bookings->shift2_totime) {
    //                                 $shifts[] = [
    //                                     'shift2' => [
    //                                         'from' => $bookings->shift2_frometime,
    //                                         'to' => $bookings->shift2_totime
    //                                     ]
    //                                 ];
    //                             }
    //                             // }
    //                             $set('available_shifts', $shifts);
    //                         } else {
    //                             // Reset values if no bookings found
    //                             $set('available_rotations', []);
    //                             $set('available_shifts', []);
    //                             $set('doctor_name', $clinic->doctor_name);
    //                         }
    //                     }
    //                 }),

    //             Forms\Components\Grid::make(2)->schema([
    //                 Forms\Components\Select::make('shift_time')
    //                     // ->label('Select Shift Time')
    //                     ->label(__('clinics.BoookingUser.resource.shift_time'))
    //                     ->options(function (callable $get) {
    //                         $shifts = collect($get('available_shifts') ?? []);
    //                         $options = [];

    //                         foreach ($shifts as $shift) {
    //                             if (isset($shift['shift1'])) {
    //                                 $from = \Carbon\Carbon::parse($shift['shift1']['from'])->format('h:i A');
    //                                 $to = \Carbon\Carbon::parse($shift['shift1']['to'])->format('h:i A');
    //                                 $options["shift1|{$from}|{$to}"] = "فترة 1: {$from} - {$to}";
    //                             }
    //                             if (isset($shift['shift2'])) {
    //                                 $from = \Carbon\Carbon::parse($shift['shift2']['from'])->format('h:i A');
    //                                 $to = \Carbon\Carbon::parse($shift['shift2']['to'])->format('h:i A');
    //                                 $options["shift2|{$from}|{$to}"] = "فترة 2: {$from} - {$to}";
    //                             }
    //                         }
    //                         return $options;
    //                     })
    //                     ->reactive()
    //                     ->afterStateUpdated(function ($state, callable $set) {
    //                         if ($state) {
    //                             try {
    //                                 // Using | as delimiter instead of _ to avoid conflicts with time format
    //                                 $parts = explode('|', $state);

    //                                 if (count($parts) !== 3) {
    //                                     throw new \Exception('Invalid shift time format');
    //                                 }

    //                                 $shiftType = $parts[0];
    //                                 $from = $parts[1];
    //                                 $to = $parts[2];

    //                                 $set('time', \Carbon\Carbon::createFromFormat('h:i A', $from)->format('H:i:s'));
    //                                 $set('to_time', \Carbon\Carbon::createFromFormat('h:i A', $to)->format('H:i:s'));
    //                                 $set('is_second_shift', $shiftType === 'shift2');
    //                             } catch (\Exception $e) {
    //                                 // Handle the error appropriately
    //                                 // You might want to log this or show a notification
    //                                 $set('time', null);
    //                                 $set('to_time', null);
    //                                 $set('is_second_shift', false);
    //                             }
    //                         }
    //                     })
    //                     ->required(),
    //             ]),

    //             Forms\Components\Hidden::make('time'),
    //             Forms\Components\Hidden::make('to_time'),
    //             Forms\Components\Hidden::make('is_second_shift'),

    //             // Forms\Components\TextInput::make('rotation')
    //             // ->label(__('clinics.BoookingUser.resource.rotation'))
    //             //     ->required()
    //             //     ->maxLength(255)
    //             //     ->required(),
    //             // Forms\Components\TextInput::make('time')
    //             // ->label(__('clinics.BoookingUser.resource.to_time'))
    //             // ->required()
    //             // ->maxLength(255)
    //             // ->required(),
    //             // Forms\Components\TimePicker::make('time')
    //             //     ->required()
    //             //     ->withoutSeconds()
    //             //     ->disabled(),
    //             // Second Shift Details (shown only if has_shift_2 is true)
    //             //   Forms\Components\Grid::make(2)
    //             //   ->schema([
    //             //       Forms\Components\TimePicker::make('shift2_frometime')
    //             //           ->label('Shift 2 From Time')
    //             //           ->withoutSeconds()
    //             //           ->disabled()
    //             //           ->visible(fn ($get) => $get('has_shift_2')),

    //             //       Forms\Components\TimePicker::make('shift2_totime')
    //             //           ->label('Shift 2 To Time')
    //             //           ->withoutSeconds()
    //             //           ->disabled()
    //             //           ->visible(fn ($get) => $get('has_shift_2')),
    //             //   ]),

    //             //   Forms\Components\TextInput::make('weekend_days')
    //             //       ->disabled(),

    //             //   Forms\Components\Toggle::make('has_shift_2')
    //             //       ->label('Has Second Shift')
    //             //       ->disabled(),

    //             Forms\Components\DatePicker::make('date')
    //                 ->label(__('clinics.BoookingUser.resource.date'))
    //                 ->required(),

    //             Forms\Components\TextInput::make('amount')
    //                 ->label(__('clinics.BoookingUser.resource.amount'))
    //                 ->reactive()
    //                 // ->disabled()
    //                 // ->disabled()
    //                 ->default(0) // Add a default value
    //                 // ->dehydrated(false)
    //                 ->numeric()
    //                 ->prefix('YER')
    //                 ->required(),

    //             Forms\Components\TextInput::make('payment_code')
    //                 ->label(__('clinics.BoookingUser.resource.payment_code'))
    //                 ->required()
    //                 ->maxLength(255),

    //             Forms\Components\Textarea::make('notes')
    //                 ->label(__('clinics.BoookingUser.resource.Notes'))
    //                 ->maxLength(65535)
    //                 ->columnSpan('full'),
    //         ])
    //     ]);
    // }

    public static function form(Form $form): Form
    {
        $clinic_idd = request()->route('clinic_id');
        return $form->schema([
           Card::make()->schema([
               Grid::make(3)->schema([
                   TextInput::make('pation_name')
                        ->required()
                        ->label(__('clinics.BoookingUser.resource.pation_name'))
                        ->maxLength(255),

                    Select::make('booktype')
                        ->required()
                        ->label(__('clinics.BoookingUser.resource.booktype'))
                        ->options([
                            'regular' => 'معاينة',
                            'followup' => 'مراجعة'
                        ]),

                    Select::make('clinic_id')
                        ->required()
                        ->label(__('clinics.BoookingUser.resource.clinic_name'))
                        ->options(Clinic::pluck('clinic_name', 'id'))
                        ->searchable()
                        ->reactive()
                        ->live()
                        ->default($clinic_idd)
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                // $clinic = Clinic::where('id', request()->route('clinic_id'))->first();
                                $clinic = Clinic::where('id', $state)->first();
                                // $clinic_idd = request()->route('clinic_id');
                                $bookings = ClinicBooking::where('clinic_id', $clinic->id)
                                    ->latest()
                                    ->first();
                                Log::info('clinic name:' . $bookings);
                                Log::info('amount :' . $bookings?->amount ?? 0);
                                if ($bookings->count() > 0) {
                                    $set('amount', $bookings?->amount ?? 0);
                                    $set('doctor_name', $clinic->doctor_name);

                                    $shifts = [];
                                    if ($bookings->fromtime && $bookings->to_time) {
                                        $shifts[] = [
                                            'shift1' => [
                                                'from' => $bookings->fromtime,
                                                'to' => $bookings->to_time
                                            ]
                                        ];
                                    }

                 if ($bookings->has_shift_2 && $bookings->shift2_frometime && $bookings->shift2_totime) {
                                        $shifts[] = [
                                            'shift2' => [
                                                'from' => $bookings->shift2_frometime,
                                                'to' => $bookings->shift2_totime
                                            ]
                                        ];
                                    }
                                    $set('available_shifts', $shifts);
                                } else {
                                    $set('available_rotations', []);
                                    $set('available_shifts', []);
                                    $set('doctor_name', $clinic->doctor_name);
                                }
                            }
                        }),
                ]),

                Grid::make(2)->schema([
                    Select::make('shift_time')
                        ->label(__('clinics.BoookingUser.resource.shift_time'))
                        ->options(function (callable $get) {
                            $shifts = collect($get('available_shifts') ?? []);
                            $options = [];

                            foreach ($shifts as $shift) {
                                if (isset($shift['shift1'])) {
                                    $from = \Carbon\Carbon::parse($shift['shift1']['from'])->format('h:i A');
                                    $to = \Carbon\Carbon::parse($shift['shift1']['to'])->format('h:i A');
                                    $options["shift1|{$from}|{$to}"] = "فترة 1: {$from} - {$to}";
                                }
                                if (isset($shift['shift2'])) {
                                    $from = \Carbon\Carbon::parse($shift['shift2']['from'])->format('h:i A');
                                    $to = \Carbon\Carbon::parse($shift['shift2']['to'])->format('h:i A');
                                    $options["shift2|{$from}|{$to}"] = "فترة 2: {$from} - {$to}";
                                }
                            }
                            return $options;
                        })
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                try {
                                    $parts = explode('|', $state);
                                    if (count($parts) !== 3) {
                                        throw new \Exception('Invalid shift time format');
                                    }
                                    $shiftType = $parts[0];
                                    $from = $parts[1];
                                    $to = $parts[2];
                                    $set('time', \Carbon\Carbon::createFromFormat('h:i A', $from)->format('H:i:s'));
                                    $set('to_time', \Carbon\Carbon::createFromFormat('h:i A', $to)->format('H:i:s'));
                                    $set('is_second_shift', $shiftType === 'shift2');
                                } catch (\Exception $e) {
                                    $set('time', null);
                                    $set('to_time', null);
                                    $set('is_second_shift', false);
                                }
                            }
                        })
                        ->required(),

                    DatePicker::make('date')
                        ->label(__('clinics.BoookingUser.resource.date'))
                        ->required(),
                ]),
                Toggle::make('is_approved')
                // ->label('Approve Booking')
                ->label('تاكيد الحجز')
                ->helperText('Only administrators can approve bookings')
                ->disabled(fn () => !auth()->user()->hasRole('super_admin'))
                ->reactive()
                ->afterStateUpdated(function($state, $record) {
                    if ($state && $record) {
                        $record->notify(new BookNotifaction ($record));
                    }
                }),
                Hidden::make('time'),
                Hidden::make('to_time'),
                Hidden::make('is_second_shift'),

                Grid::make(3)->schema([
                    TextInput::make('amount')
                        ->label(__('clinics.BoookingUser.resource.amount'))
                        // ->reactive()
                        ->default(0)
                        ->numeric()
                        ->disabled()
                        ->dehydrated(true)
                        ->prefix('YER')
                        ->required(),

                    TextInput::make('payment_code')
                        ->label(__('clinics.BoookingUser.resource.payment_code'))
                        ->nullable()
                        ->maxLength(255),

                    Textarea::make('notes')
                      ->nullable()
                        ->label(__('clinics.BoookingUser.resource.Notes'))
                        ->maxLength(65535)
                        ->rows(2),
                ]),
            ])->columns(1)->compact(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pation_name')
                    // ->label('Patient Name')
                    ->label(__('clinics.BoookingUser.resource.pation_name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('booktype')
                    ->label(__('clinics.BoookingUser.resource.booktype'))
                    ->colors([
                        'warning' => 'emergency',
                        'success' => 'regular',
                        'primary' => 'followup',
                    ]),

                Tables\Columns\TextColumn::make('Clinic.clinic_name')
                    ->label(__('clinics.BoookingUser.resource.clinic_name'))
                    ->searchable()
                    ->sortable(),

                // Tables\Columns\TextColumn::make('doctor_name')
                //     ->searchable(),

                Tables\Columns\TextColumn::make('date')
                    ->label(__('clinics.BoookingUser.resource.date'))
                    ->date()
                    ->sortable(),

                // Tables\Columns\TextColumn::make('rotation')
                // ->label(__('clinics.BoookingUser.resource.rotation'))
                // ->searchable()
                // ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label(__('clinics.BoookingUser.resource.amount'))
                    ->money()
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_code')
                    ->label(__('clinics.BoookingUser.resource.payment_code'))
                    ->searchable(),

                    Tables\Columns\IconColumn::make('is_approved')
                    // ->label(__('halls.hallBooking.resource.'))
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('booktype')
                    ->label(__('clinics.BoookingUser.resource.booktype'))
                    ->options([
                        'regular' => 'Regular',
                        'emergency' => 'Emergency',
                        'followup' => 'Follow-up'
                    ]),
                // Tables\Filters\DateFilter::make('date'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\Action::make('approve')
                    ->label('تاكيد الحجز')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn ($record) => !$record->is_approved && auth()->user()->hasRole('super_admin'))
                    ->action(function ($record) {
                        $record->update(['is_approved' => true]);
                        $record->notify(new BookNotifaction($record));
                    }),

                    // ->actions([

                ]),

                // ->bulkActions([
                //     Tables\Actions\BulkActionGroup::make([
                //         Tables\Actions\DeleteBulkAction::make(),
                //     ]),
                // ]),
            ]);
    }

    protected static function sendSMSNotification($phone, $message)
    {
        // Replace with your SMS gateway configuration
        $smsGatewayUrl = config('services.sms.url');
        $apiKey = config('services.sms.key');
        try {
            Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
            ])->post($smsGatewayUrl, [
                'phone' => $phone,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            // Log the error but don't stop the process
            Log::error("SMS notification failed: " . $e->getMessage());
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookingUsers::route('/'),
            'create' => Pages\CreateBookingUser::route('/create/{clinic_id}'),
            'edit' => Pages\EditBookingUser::route('/{record}/edit'),
        ];
    }
}
