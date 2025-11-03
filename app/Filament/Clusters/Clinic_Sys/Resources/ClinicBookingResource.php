<?php

namespace App\Filament\Clusters\Clinic_Sys\Resources;
use App\Filament\Clusters\Clinic_Sys;
use App\Filament\Clusters\Clinic_Sys\Resources\ClinicBookingResource\Pages;
use App\Models\clinics\Clinic;
use App\Models\clinics\ClinicBooking;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicBookingResource extends Resource
{
    protected static ?string $model = ClinicBooking::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Clinic Bookings';
    protected static ?string $cluster = Clinic_Sys::class;
    protected static ?int $navigationSort = 14;

    public static function getNavigationGroup(): ?string
    {

        return trans('clinics.clinics.Admin');
    }

    public static function getNavigationLabel(): string
    {
        return trans('clinics.BoookingBrice.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('clinics.BoookingBrice.navigation');
    }

    public static function getLabel(): string
    {
        return trans('clinics.BoookingBrice.single');
    }
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Card::make()->schema([

                Forms\Components\Select::make('clinic_id')
                    // ->label('Hall')
                    ->label(__('clinics.BoookingBrice.resource.clinic_name'))
                    ->options(Clinic::query()->pluck('clinic_name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),
                // Forms\Components\TextInput::make('BookNumber')
                //     ->required()
                //     ->maxLength(255)
                //     ->default('BK-' . strtoupper(uniqid())),

                // Forms\Components\TextInput::make('rotation')
                // ->label(__('clinics.BoookingBrice.resource.rotation'))
                //     ->required()
                //     ->maxLength(255),

                // Forms\Components\TimePicker::make('fromtime')
                // ->label(__('clinics.BoookingBrice.resource.from_time'))
                //     ->required()
                //     ->withoutSeconds(),

                // Forms\Components\TimePicker::make('to_time')
                // ->label(__('clinics.BoookingBrice.resource.to_time'))
                //     ->required()
                //     ->withoutSeconds(),

                Forms\Components\Section::make(__('clinics.BoookingBrice.resource.shift1'))->schema([
                    Grid::make(2)
                ->columnSpan('full')

                    ->schema([
                        TimePicker::make('fromtime')
                            ->required()
                            ->default('08:00:00')
                            ->label(__('clinics.BoookingBrice.resource.sh_from_time')),
                        TimePicker::make('to_time')
                            ->required()
                            ->default('12:00:00')
                            ->label(__('clinics.BoookingBrice.resource.sh_to_time')),

                    ]),
                ]),

                //  Toggle::make('has_shift_2')
                //  ->required()
                //  ->label(' لدية فترة 2: '),
                //  Grid::make(2)
                //  ->schema([
                //     TimePicker::make('shift2_frometime')
                //         ->required()
                //         ->default('02:00:00')
                //         ->label('الفترة الثانية من')
                //         ->visible(fn (Get $get): bool => $get('has_shift_2') === true),
                //     TimePicker::make('shift2_totime')
                //         ->required()
                //         ->default('09:59:59')
                //         ->label('الفترة الثانية الى')
                //         ->visible(fn (Get $get): bool => $get('has_shift_2') === true),
                // ])
                // ->visible(fn (Get $get): bool => $get('has_shift_2') === true),


                // Second Shift Toggle and Fields
                Forms\Components\Toggle::make('has_shift_2')
                ->label(__('clinics.BoookingBrice.resource.has_shift2'))
                    ->reactive(),
                    Forms\Components\Section::make(__('clinics.BoookingBrice.resource.shift2'))->schema([
                        Grid::make(2)
                    ->columnSpan('full')
                    ->schema([
                        Forms\Components\TimePicker::make('shift2_frometime')
                            // ->label('Shift 2 From')
                            ->label(__('clinics.BoookingBrice.resource.sh_from_time'))
                            ->withoutSeconds(),

                        Forms\Components\TimePicker::make('shift2_totime')
                        ->label(__('clinics.BoookingBrice.resource.sh_to_time'))
                            // ->label('Shift 2 To')
                            ->withoutSeconds(),
                    ])  ])

                    ->visible(fn(callable $get) => $get('has_shift_2')),



             // Weekend Days as CheckboxList
             Grid::make(1)->schema([
                CheckboxList::make('weekend_days')
                    ->label('Weekend Days')
                    ->options([
                        'Sunday' => 'الأحد',
                        'Monday' => 'الأثنين',
                        'Tuesday' => 'الثلاثاء',
                        'Wednesday' => 'الأربعاء',
                        'Thursday' => 'الخميس',
                        'Friday' => 'الحمعة',
                        'Saturday' => 'السبت',
                    ])
                    ->columns(7)
                    ->gridDirection('row')
                    ->label(__('clinics.BoookingBrice.resource.weekend'))
                    // ->helperText('Select the weekend days for this booking')
            ])->columnSpan('full'),

                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('amount')
                        ->label(__('clinics.BoookingBrice.resource.amount'))
                        ->required()
                        ->numeric()
                        ->prefix('$'),

                ]),

                Forms\Components\Textarea::make('notes')
                    ->label(__('clinics.BoookingBrice.resource.Notes'))
                    ->maxLength(65535)
                    ->nullable()
                    ->columnSpan('full'),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('BookNumber')
                    ->label(__('clinics.BoookingBrice.resource.BookNumber'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('Clinic.clinic_name')
                    ->label(__('clinics.BoookingBrice.resource.clinic_name'))
                    ->searchable()
                    ->sortable(),

                // Tables\Columns\TextColumn::make('rotation')
                // ->label(__('clinics.BoookingBrice.resource.rotation'))
                //     ->searchable(),

                // Tables\Columns\TextColumn::make('fromtime')
                //     ->label(__('clinics.BoookingBrice.resource.from_time'))
                //     ->time()
                //     ->sortable(),

                // Tables\Columns\TextColumn::make('to_time')
                //     ->label(__('clinics.BoookingBrice.resource.to_time'))
                //     ->time()
                //     ->sortable(),

                // Tables\Columns\TextColumn::make('shift2_frometime')
                //     ->label(__('clinics.BoookingBrice.resource.from_time'))
                //     ->time()
                //     ->sortable(),

                // Tables\Columns\TextColumn::make('shift2_totime')
                //     ->label(__('clinics.BoookingBrice.resource.to_time'))
                //     ->time()
                //     ->sortable(),

                // First Shift
                Tables\Columns\TextColumn::make('fromtime')
                    // ->label('Shift 1')
                    ->label(__('clinics.BoookingBrice.resource.shift1'))
                    ->formatStateUsing(function ($record) {
                        $fromTime = $record->fromtime ? Carbon::parse($record->fromtime)->format('h:i A') : '';
                        $toTime = $record->to_time ? Carbon::parse($record->to_time)->format('h:i A') : '';

                        if ($fromTime && $toTime) {
                            return "{$fromTime} - {$toTime}";
                        }
                        return '-';
                    }),

                // Second Shift (only shows if has_shift_2 is true)
                Tables\Columns\TextColumn::make('shift2_frometime')
                ->label(__('clinics.BoookingBrice.resource.shift2'))
                    ->formatStateUsing(function ($record) {
                        if (!$record->has_shift_2) {
                            return '-';
                        }

                        $fromTime = $record->shift2_frometime ? Carbon::parse($record->shift2_frometime)->format('h:i A') : '';
                        $toTime = $record->shift2_totime ? Carbon::parse($record->shift2_totime)->format('h:i A') : '';

                        if ($fromTime && $toTime) {
                            return "{$fromTime} - {$toTime}";
                        }

                        return '-';
                    }),

                    Tables\Columns\TextColumn::make('weekend_days')
                    ->label(__('clinics.BoookingBrice.resource.weekend'))
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->wrap(),

                Tables\Columns\TextColumn::make('amount')
                    ->label(__('clinics.BoookingBrice.resource.amount'))
                    ->money()
                    ->sortable(),

                // Tables\Columns\TextColumn::make('rebate_amount')
                // ->label(__('clinics.BoookingBrice.resource.Rebate'))
                //     ->money()
                //     ->sortable(),

                // Tables\Columns\TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    // ->actions([

                ]),

                // ->bulkActions([
                //     Tables\Actions\BulkActionGroup::make([
                //         Tables\Actions\DeleteBulkAction::make(),
                //     ]),
                // ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClinicBookings::route('/'),
            // 'create' => Pages\CreateClinicBooking::route('/create'),
            'edit' => Pages\EditClinicBooking::route('/{record}/edit'),
        ];
    }
}
