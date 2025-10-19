<?php

namespace App\Filament\Clusters\Hallsys\Resources;

use App\Filament\Clusters\Hallsys;
use App\Filament\Clusters\Hallsys\Resources\BookingCondationResource\Pages;
use App\Filament\Clusters\Hallsys\Resources\BookingCondationResource\RelationManagers;
use App\Models\BookingCondation;
use App\Models\halls\BookingCondition;
use App\Models\halls\Hall;
use App\Models\halls\Insurance;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookingCondationResource extends Resource
{
    protected static ?string $model = BookingCondition::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Booking Conditions';
    protected static ?string $cluster = Hallsys::class;
    protected static ?int $navigationSort = 15;

    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('halls.halls.Admin');
    }

    public static function getNavigationLabel(): string
    {
        return trans('halls.BookingCondation.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.BookingCondation.navigation');
    }

    public static function getLabel(): string
    {
        return trans('halls.BookingCondation.single');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
           Card::make()->schema([
               RichEditor::make('condation')
                    ->required()
                    ->label('Conditions')
                    ->label(__('halls.BookingCondation.resource.Condation'))
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'bulletList',
                        'orderedList',
                    ])
                    ->columnSpan('full'),


               Grid::make()->schema([
                    //TextInput::make('insurance')
                    // ->label(__('halls.BookingCondation.resource.insurance'))
                    //     ->required()
                    //     ->maxLength(255),

                   Select::make('hall_id')
                    // ->label('Hall')
                    ->label(__('halls.BookingCondation.resource.hall_name'))
                    ->options(Hall::query()->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

               Select::make('insurance')
                    // ->label('Hall')
                    ->label(__('halls.BookingCondation.resource.insurance'))
                    ->options(Insurance::query()->pluck('type', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                ])->columns(2),
               Textarea::make('notes')
                ->label(__('halls.BookingCondation.resource.Notes'))
                    ->maxLength(255)
                    ->nullable()
                    ->columnSpan('full'),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('uuid')
                    ->searchable()
                    ->label(__('halls.BookingCondation.resource.UUID'))
                    ->copyable()
                    ->label('UUID'),

                    Tables\Columns\TextColumn::make('hall.name')
                    ->label(__('halls.Insurance.resource.hall_name'))
                        ->searchable()
                        ->sortable(),

                // Tables\Columns\TextColumn::make('insurance.type')
                //     ->searchable()
                //     ->label(__('halls.BookingCondation.resource.insurance'))
                //     ->sortable(),

                    // Tables\Columns\TextColumn::make('hall.type')
                    // ->searchable()
                    // ->label(__('halls.BookingCondation.resource.insurance'))
                    // ->sortable(),

                    Tables\Columns\TextColumn::make('notes')
                    ->words(10)
                    ->label(__('halls.BookingCondation.resource.Notes'))
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        return $column->getState();
                    }),


                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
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
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),

            ]);
            // ->actions([
            //     Tables\Actions\ViewAction::make(),
            //     Tables\Actions\EditAction::make(),
            // ])
            // ->bulkActions([
            //     Tables\Actions\DeleteBulkAction::make(),
            // ]);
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
            'index' => Pages\ListBookingCondations::route('/'),
            // 'create' => Pages\CreateBookingCondation::route('/create'),
            'edit' => Pages\EditBookingCondation::route('/{record}/edit'),
        ];
    }
}
