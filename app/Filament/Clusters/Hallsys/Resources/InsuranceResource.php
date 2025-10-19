<?php
namespace App\Filament\Clusters\Hallsys\Resources;

use App\Filament\Clusters\Hallsys;
use App\Filament\Clusters\Hallsys\Resources;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use App\Filament\Clusters\Hallsys\Resources\InsuranceResource\Pages;
use App\Models\halls\Hall;
use App\Models\halls\Insurance;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class InsuranceResource extends Resource
{
    protected static ?string $model = Insurance::class;
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Insurance';
    protected static ?string $cluster = Hallsys::class;
    protected static ?int $navigationSort =19;
    public static function getNavigationLabel(): string
    {
        return trans('halls.Insurance.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.Insurance.navigation');
    }

    public static function getLabel(): string
    {
        return trans('halls.Insurance.single');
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
               Select::make('hall_id')
                    // ->label('Hall')
                    ->label(__('halls.Insurance.resource.hall_name'))
                    ->options(Hall::query()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),

               TextInput::make('type')
                ->label(__('halls.Insurance.resource.type'))
                    ->required()
                    ->maxLength(255),

               Textarea::make('notes')
                ->label(__('halls.Insurance.resource.notes'))
                    ->maxLength(65535)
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
                    ->copyable()
                    ->label(__('halls.Insurance.resource.UUID')),
                    // ->label('UUID'),

                Tables\Columns\TextColumn::make('hall.name')
                ->label(__('halls.Insurance.resource.hall_name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                ->label(__('halls.Insurance.resource.type'))
                    ->searchable()
                    ->sortable(),


                    Tables\Columns\TextColumn::make('notes')
                    ->words(10)
                    ->label(__('halls.Insurance.resource.notes'))
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        return $column->getState();
                    }),

                // Tables\Columns\TextColumn::make('notes')
                // ->label(__('halls.Insurance.resource.notes'))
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
                Tables\Filters\SelectFilter::make('hall_id')
                    // ->label('Hall')
                    ->label(__('halls.Insurance.resource.hall_name'))
                    ->options(Hall::query()->pluck('name', 'id')),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    // ->actions([

                ]),
            ]);
            // ->bulkActions([
            //     Tables\Actions\BulkActionGroup::make([
            //         Tables\Actions\DeleteBulkAction::make(),
            //     ]),
            // ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInsurances::route('/'),
            // 'create' => Pages\CreateInsurance::route('/create'),
            'edit' => Pages\EditInsurance::route('/{record}/edit'),
        ];
    }
}
