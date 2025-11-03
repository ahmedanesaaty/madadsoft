<?php

namespace App\Filament\Clusters\Hallsys\Resources;
use App\Filament\Clusters\Hallsys;
use App\Filament\Clusters\Hallsys\Resources\BookingPriceResource\Pages;
use App\Filament\Clusters\Hallsys\Resources\BookingPriceResource\RelationManagers;
use App\Models\halls\BookingPrice;
use App\Models\halls\Hall;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookingPriceResource extends Resource
{
    protected static ?string $model = BookingPrice::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = Hallsys::class;
    protected static ?int $navigationSort = 15;

    public static function getNavigationLabel(): string
    {
        return trans('halls.BoookingBrice.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.BoookingBrice.navigation');
    }

    public static function getLabel(): string
    {
        return trans('halls.BoookingBrice.single');
    }
    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('halls.halls.Admin');
    }
    public static function form(Form $form): Form
    {
        return $form->schema([
           Card::make()->schema([
                Grid::make()->schema([
                DatePicker::make('Date')
                ->required()->default(now())
                    ->label(__('halls.BoookingBrice.resource.Date')),

                DatePicker::make('to_date')
                    ->required()->default(now())
                    ->label(__('halls.BoookingBrice.resource.to_date')),
                ]),

                    Grid::make()->schema([
                        TextInput::make('amount')
                            // ->required()
                            ->label(__('halls.BoookingBrice.resource.amount'))
                            ->numeric()
                            ->prefix(fn ($record) => $record?->currency ?? 'YER')
                            // ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set, $get) =>
                                $set('amountAfterRebate', $state - ($get('rebate') ?? 0))
                            ),

                       TextInput::make('rebate')
                            // ->required()
                            ->label(__('halls.BoookingBrice.resource.Rebate'))
                            ->numeric()
                            ->prefix(fn ($record) => $record?->currency ?? 'YER')
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set, $get) =>
                                $set('amountAfterRebate', ($get('amount') ?? 0) - $state)
                            ),

                       TextInput::make('amountAfterRebate')
                            ->numeric()
                            ->label(__('halls.BoookingBrice.resource.Amount_After_Rebate'))
                            ->prefix(fn ($record) => $record?->currency ?? 'YER')
                            ->disabled()
                            ->dehydrated(true),
                    ])->columns(3),


                    //Select::make('hall_id')
                    // ->relationship('hall', 'name')
                    // ->default(null)
                    // ->label(__("station.Customer.resource.account_id")),
               Grid::make()->schema([
                   Select::make('hall_id')
                    // ->label('Hall')
                    ->label(__('halls.BoookingBrice.resource.hall_name'))
                    ->options(Hall::query()->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                   Select::make('currency')
                    ->label(__('halls.BoookingBrice.resource.Currency'))
                        ->required()
                        ->options([
                            'YER' => 'يمني',
                            'SAR' => 'سعودي ',
                            'USD' => 'دولار ',
                        ]),

                   Select::make('book_type')
                        ->required()
                        ->label(__('halls.BoookingBrice.resource.Book_type'))
                        ->options([
                            'normal' => 'عادي',
                            'tables' => 'طاولات',
                            // 'weekly' => 'Weekly',
                            // 'monthly' => 'Monthly',
                        ]),
                ])->columns(3),

               Textarea::make('notes')
                ->label(__('halls.BoookingBrice.resource.Notes'))
                    ->maxLength(255)
                    ->columnSpan('full'),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('Date')
                    ->date()
                    ->label(__('halls.BoookingBrice.resource.Date'))
                    ->sortable(),

                    Tables\Columns\TextColumn::make('to_date')
                    ->date()
                    ->label(__('halls.BoookingBrice.resource.to_date'))
                    ->sortable(),


                Tables\Columns\TextColumn::make('amount')
                    ->money(fn ($record) => $record->currency)
                    ->label(__('halls.BoookingBrice.resource.amount'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('rebate')
                ->label(__('halls.BoookingBrice.resource.Rebate'))
                    ->money(fn ($record) => $record->currency),

                Tables\Columns\TextColumn::make('amountAfterRebate')
                ->label(__('halls.BoookingBrice.resource.Amount_After_Rebate'))
                    ->money(fn ($record) => $record->currency)
                    ->sortable(),

                Tables\Columns\TextColumn::make('hall.name')
                ->label(__('halls.BoookingBrice.resource.hall_name'))
                    ->badge()
                    // ->label('hall name')
                    ->sortable(),

                    Tables\Columns\TextColumn::make('book_type')
                    ->badge()
                    ->label(__('halls.BoookingBrice.resource.Book_type'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('currency')
                ->label(__('halls.BoookingBrice.resource.Currency'))
                    ->sortable(),
            ])
            ->defaultSort('Date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('book_type')
                ->label(__('halls.BoookingBrice.resource.Book_type'))
                    ->options([
                        'normal' => 'عادي',
                        'tables' => 'طاولات',
                        // 'weekly' => 'Weekly',
                        // 'monthly' => 'Monthly',
                    ]),

                Tables\Filters\SelectFilter::make('currency')
                ->label(__('halls.BoookingBrice.resource.Currency'))
                    ->options([
                        'USD' => 'US Dollar',
                        'EUR' => 'Euro',
                        'GBP' => 'British Pound',
                    ])

                    ])->actions([

                        Tables\Actions\ActionGroup::make([
                            Tables\Actions\ViewAction::make(),
                            Tables\Actions\EditAction::make(),
                            Tables\Actions\DeleteAction::make(),
                            // ->actions([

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
            'index' => Pages\ListBookingPrices::route('/'),
            // 'create' => Pages\CreateBookingPrice::route('/create'),
            'edit' => Pages\EditBookingPrice::route('/{record}/edit'),
        ];
    }
}
