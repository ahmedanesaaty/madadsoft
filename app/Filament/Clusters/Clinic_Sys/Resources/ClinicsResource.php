<?php

namespace App\Filament\Clusters\Clinic_Sys\Resources;
use App\Filament\Clusters\Clinic_Sys;
use App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource\Pages;
use App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource\RelationManagers;
use App\Models\Clinics;
use App\Models\clinics\Clinic;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Joshembling\ImageOptimizer\Components\SpatieMediaLibraryFileUpload;

class ClinicsResource extends Resource
{
    protected static ?string $model = Clinic::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = Clinic_Sys::class;
    protected static ?int $navigationSort = 14;

    public static function getNavigationGroup(): ?string
    {

        return trans('clinics.clinics.Admin');
    }
    public static function getNavigationLabel(): string
    {
        return trans('clinics.clinic.label');
    }

    public static function getPluralLabel(): string
    {
        return trans('clinics.clinic.navigation');
    }

    public static function getLabel(): string
    {
        return trans('clinics.clinic.single');
    }
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Card::make()->schema([

                Forms\Components\TextInput::make('clinic_name')
                    ->required()
                    ->label(__("clinics.clinic.resource.name"))
                    ->maxLength(255),

                Forms\Components\TextInput::make('doctor_name')
                    ->required()
                    ->label(__("clinics.clinic.resource.doctor_name"))
                    ->maxLength(255),

                    Forms\Components\TextInput::make('Specialization')
                    // ->label(__("clinics.clinic.resource.address"))
                    ->label(__("التخصص"))
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->label(__("clinics.clinic.resource.mobile"))
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('Address')
                    ->label(__("clinics.clinic.resource.address"))
                    ->required()
                    ->maxLength(255),




                // Forms\Components\FileUpload::make('image')
                // ->label(__("clinics.clinic.resource.photo"))
                //     ->image()
                //     ->required(),



                Forms\Components\Grid::make(1)
                    ->schema([
                        // SpatieMediaLibraryFileUpload::make('image')
                        //     ->collection('photo')
                        //     ->label(__('halls.evidence.resource.photo'))
                        //     ->image()
                        //     ->required()
                        //     ->maxSize(5120),
                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->maxFiles(5)
                            //->maxParallelUploads(3)
                            //			->multiple()
                            //		->maxParallelUploads(1)
                            ->directory('clinic/images')
                            //->deletable(false),
                            // ->acceptedFileTypes(['.jpeg']),
                            ->deleteUploadedFileUsing(function ($record) {
                                (new self())->removeImage($record->images);
                            })
                            ->label(__("clinics.clinic.resource.photo")),
                        // FileUpload::make('image')
                        //     ->collection('image')
                        //     ->multiple()
                        //     ->label(__("clinics.clinic.resource.photo"))
                        //     ->image()
                        //     ->maxSize(5120)
                        //     ->enableReordering(),

                        // SpatieMediaLibraryFileUpload::make('videos')
                        //     ->collection('videos')
                        //     ->label(__('halls.evidence.resource.Vidio'))
                        //     ->multiple()
                        //     ->acceptedFileTypes(['video/mp4'])
                        //     ->maxSize(102400), // 100MB
                    ]),

                Forms\Components\Textarea::make('notes')
                    ->label(__("clinics.clinic.resource.Notes"))
                    ->maxLength(65535)
                    ->required()
                    ->columnSpan('full'),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('clinic_name')
                    ->searchable()
                    ->label(__("clinics.clinic.resource.name"))
                    ->sortable(),

                Tables\Columns\TextColumn::make('doctor_name')
                    ->label(__("clinics.clinic.resource.doctor_name"))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label(__("clinics.clinic.resource.mobile"))
                    ->searchable(),

                Tables\Columns\TextColumn::make('Address')
                    ->label(__("clinics.clinic.resource.address"))
                    ->searchable(),

                Tables\Columns\TextColumn::make('Specialization')
                    ->label(__("التخصص"))
                    // ->label(__("clinics.clinic.resource.address"))
                    ->searchable(),

                Tables\Columns\ImageColumn::make('image')
                    // ->url(fn($record) => asset('storage/uploads/images/' . $record->images))
                    ->width(50)
                    ->height(50)
                    ->circular()
                    ->label(__("clinics.clinic.resource.photo")),
                // Tables\Columns\ImageColumn::make('image')
                // ->label(__("clinics.clinic.resource.photo"))
                //     ->circular(),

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
            'index' => Pages\ListClinics::route('/'),
            // 'create' => Pages\CreateClinics::route('/create'),
            'edit' => Pages\EditClinics::route('/{record}/edit'),
        ];
    }
}
