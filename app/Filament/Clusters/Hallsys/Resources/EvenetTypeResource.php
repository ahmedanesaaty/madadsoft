<?php

namespace App\Filament\Clusters\Hallsys\Resources;
use App\Filament\Clusters\Hallsys;
use App\Filament\Clusters\Hallsys\Resources\EvenetTypeResource\Pages;
use App\Filament\Clusters\Hallsys\Resources\EvenetTypeResource\RelationManagers;
use App\Models\EvenetType;
use App\Models\halls\EventType;
use App\Models\halls\Hall;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EvenetTypeResource extends Resource
{
    protected static ?string $model = EventType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = Hallsys::class;
    protected static ?int $navigationSort = 16;


    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('halls.halls.Admin');
    }
    public static function getNavigationLabel(): string
    {
        return trans('halls.EventType.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.EventType.navigation');
    }

    public static function getLabel(): string
    {
        return trans('halls.EventType.single');
    }
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Card::make()->schema([
                Forms\Components\TextInput::make('type')
                ->label(__('halls.EventType.resource.type'))
                    ->required()
                    ->maxLength(255),
                    Forms\Components\Select::make('hall_id')
                    ->label(__('halls.EventType.resource.hall_name'))
                    // ->label('Hall')
                    ->options(Hall::query()->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                Forms\Components\Textarea::make('notes')
                ->label(__('halls.EventType.resource.Notes'))
                    ->maxLength(255)
                    ->columnSpan('full'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                    Tables\Columns\TextColumn::make('hall.name')
                    ->label(__('halls.EventType.resource.hall_name'))
                    ->badge()
                    // ->label('hall name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                ->label(__('halls.EventType.resource.type'))
                    ->searchable()
                    ->sortable(),

                    Tables\Columns\TextColumn::make('uuid')
                    ->searchable()
                    ->label(__('halls.EventType.resource.UUID'))
                    ->copyable(),
                    // ->label('UUID'),

                    Tables\Columns\TextColumn::make('notes')
                    ->words(10)
                    ->label(__('halls.EventType.resource.Notes'))
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        return $column->getState();
                    }),
                // Tables\Columns\TextColumn::make('notes')
                //     ->limit(50)
                //     ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                //         $state = $column->getState();
                //         if (strlen($state) <= $column->getLimit()) {
                //             return null;
                //         }
                //         return $state;
                //     }),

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
            //     Tables\Actions\EditAction::make(),
            //     Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListEvenetTypes::route('/'),
            // 'create' => Pages\CreateEvenetType::route('/create'),
            'edit' => Pages\EditEvenetType::route('/{record}/edit'),
        ];
    }
}
