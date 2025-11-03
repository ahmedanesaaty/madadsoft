<?php

namespace App\Filament\Clusters\Hallsys\Resources;
use App\Filament\Clusters\Hallsys;
use App\Filament\Clusters\Hallsys\Resources\HallsResource\Pages;
use App\Filament\Clusters\Hallsys\Resources\HallsResource\RelationManagers;
use App\Models\halls\Hall;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Joshembling\ImageOptimizer\Components\SpatieMediaLibraryFileUpload;

class HallsResource extends Resource
{
    protected static ?string $model = Hall::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = Hallsys::class;
    protected static ?int $navigationSort = 18;
    public static function getNavigationLabel(): string
    {
        return trans('halls.evidence.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.evidence.navigation');
    }
    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('halls.halls.Admin');
    }
    public static function getLabel(): string
    {
        return trans('halls.evidence.single');
    }
    // public static function getNavigationGroup(): ?string
    // {
    //    // return config('filament-users.group');
    //    return    trans('mada.navGroups.currencySelling');
    // }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Card::make()
                    ->schema([
                       TextInput::make('name')
                            ->required()
                            ->label(__('halls.evidence.resource.name'))
                            ->maxLength(255),

                       TextInput::make('address')
                            ->required()
                            ->label(__('halls.evidence.resource.address'))
                            ->maxLength(255),

                       TextInput::make('mobile')
                        ->label(__('halls.evidence.resource.mobile'))
                            ->required()
                            ->tel()
                            ->maxLength(255),

                       TextInput::make('contact_person')
                        ->label(__('halls.evidence.resource.contact_person'))
                            ->required()
                            ->maxLength(255),

                       TextInput::make('city')
                                    ->required()
                                    ->label(__('halls.evidence.resource.city'))
                                    ->maxLength(255),

                       Textarea::make('about_halls')
                        ->label(__('halls.evidence.resource.about_halls'))
                            ->required()
                            ->maxLength(65535)
                            ->rows(3),

                       Textarea::make('notes')
                        ->label(__('halls.evidence.resource.Notes'))
                            ->maxLength(65535)
                            ->rows(3),

                           Grid::make(1)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('photo')
                                    ->collection('photo')
                                    ->label(__('halls.evidence.resource.photo'))
                                    ->image()
                                    ->required()
                                    ->maxSize(5120),

                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->collection('gallery')
                                    ->multiple()
                                    ->label(__('halls.evidence.resource.Gallary'))
                                    ->image()
                                    ->maxSize(5120)
                                    ->enableReordering(),

                                SpatieMediaLibraryFileUpload::make('videos')
                                    ->collection('videos')
                                    ->label(__('halls.evidence.resource.Vidio'))
                                    ->multiple()
                                    ->acceptedFileTypes(['video/mp4'])
                                    ->maxSize(102400), // 100MB
                            ]),
                           RichEditor::make('condation')
                            ->required()
                            ->label(__('halls.evidence.resource.Condations'))
                            ->columnSpan('full'),

                        //FileUpload::make('photo')
                        //     ->image()
                        //     ->required()
                        //     ->directory('halls')
                        //     ->maxSize(5120) // 5MB
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label(__('halls.evidence.resource.name'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('address')
                ->label(__('halls.evidence.resource.address'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('mobile')
                ->label(__('halls.evidence.resource.mobile')),

                Tables\Columns\TextColumn::make('contact_person')
                ->label(__('halls.evidence.resource.contact_person'))
                    ->searchable(),

                    Tables\Columns\TextColumn::make('city')
                    ->label(__('halls.evidence.resource.city'))
                    ->searchable(),

                Tables\Columns\ImageColumn::make('photo')
                ->label(__('halls.evidence.resource.photo'))
                    ->circular(),

                Tables\Columns\TextColumn::make('created_at')
                // ->label(__('halls.evidence.resource.'))
                    ->dateTime()
                    ->sortable(),
            ])
            // ->filters([
            //     //
            // ])

            ->filters([
                Tables\Filters\SelectFilter::make('name')
                ->label(__('halls.evidence.resource.name'))
                ->options(Hall::query()->pluck('name', 'id')),
                    // ->options([
                    //     'normal' => 'عادي',
                    //     'tables' => 'طاولات',
                    //     // 'weekly' => 'Weekly',
                    //     // 'monthly' => 'Monthly',
                    // ]),

                Tables\Filters\SelectFilter::make('city')
                ->label(__('halls.evidence.resource.city'))
                ->options(Hall::query()->pluck('city', 'id')),
                    // ->options([
                    //     'USD' => 'US Dollar',
                    //     'EUR' => 'Euro',
                    //     'GBP' => 'British Pound',
                    // ])

                    ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    // Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    // ->actions([

                ]),
            // ])
            // ->bulkActions([
            //     Tables\Actions\BulkActionGroup::make([
            //         Tables\Actions\DeleteBulkAction::make(),
            //     ]),
            ]);
            // ->actions([
            //     Tables\Actions\EditAction::make(),
            //     Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListHalls::route('/'),
            // 'create' => Pages\CreateHalls::route('/create'),
            'edit' => Pages\EditHalls::route('/{record}/edit'),
        ];
    }
}
