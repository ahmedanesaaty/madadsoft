<?php

// namespace App\Filament\Clusters\Clinic_Sys\Resources;
// use App\Filament\Clusters\Clinic_Sys;
// use App\Filament\Clusters\Clinic_Sys\Resources\ClinicResource\Pages;
// use App\Models\clinics\Clinic;
// use Filament\Forms;
// use Filament\Forms\Form;
// use Filament\Resources\Resource;
// use Filament\Tables;
// use Filament\Tables\Table;

// class ClinicResource extends Resource
// {
    // protected static ?string $model = Clinic::class;
//     // protected static ?string $navigationIcon = 'heroicon-o-office-building';
//     protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
//     protected static ?string $navigationLabel = 'Clinics';
//     protected static ?string $cluster = Clinic_Sys::class;
//     protected static ?int $navigationSort = 1;

//     public static function getNavigationGroup(): ?string
//     {

//       return trans('clinics.clinics.Admin');
//     }
//     public static function getNavigationLabel(): string
//     {
//         return trans('clinics.clinic.label');
//     }

//     public static function getPluralLabel(): string
//     {
//         return trans('clinics.clinic.navigation');
//     }

//     public static function getLabel(): string
//     {
//         return trans('clinics.clinic.single');
//     }
//     public static function form(Form $form): Form
//     {
//         return $form->schema([
//             Forms\Components\Card::make()->schema([

//                 Forms\Components\TextInput::make('clinic_name')
//                 ->required()
//                 ->label(__("clinics.clinic.resource.name"))
//                 ->maxLength(255),

//                 Forms\Components\TextInput::make('doctor_name')
//                     ->required()
//                     ->label(__("clinics.clinic.resource.doctor_name"))
//                     ->maxLength(255),

//                 Forms\Components\TextInput::make('phone')
//                     ->tel()
//                     ->label(__("clinics.clinic.resource.mobile"))
//                     ->required()
//                     ->maxLength(255),

//                 Forms\Components\TextInput::make('Address')
//                 ->label(__("clinics.clinic.resource.address"))
//                     ->required()
//                     ->maxLength(255),

//                 Forms\Components\FileUpload::make('image')
//                 ->label(__("clinics.clinic.resource.photo"))
//                     ->image()
//                     ->required(),

//                 Forms\Components\Textarea::make('notes')
//                 ->label(__("clinics.clinic.resource.Notes"))
//                     ->maxLength(65535)
//                     ->columnSpan('full'),
//             ])
//         ]);
//     }

//     public static function table(Table $table): Table
//     {
//         return $table
//             ->columns([
//                 Tables\Columns\TextColumn::make('clinic_name')
//                 ->searchable()
//                 ->label(__("clinics.clinic.resource.name"))
//                 ->sortable(),

//                 Tables\Columns\TextColumn::make('doctor_name')
//                 ->label(__("clinics.clinic.resource.doctor_name"))
//                     ->searchable()
//                     ->sortable(),

//                 Tables\Columns\TextColumn::make('phone')
//                 ->label(__("clinics.clinic.resource.mobile"))
//                     ->searchable(),

//                 Tables\Columns\TextColumn::make('Address')
//                 ->label(__("clinics.clinic.resource.address"))
//                     ->searchable(),

//                 Tables\Columns\ImageColumn::make('image')
//                 ->label(__("clinics.clinic.resource.photo"))
//                     ->circular(),

//                 // Tables\Columns\TextColumn::make('created_at')
//                 //     ->dateTime()
//                 //     ->sortable(),
//             ])
//             ->filters([
//                 //
//             ])
//             ->actions([
//                 Tables\Actions\ActionGroup::make([
//                     Tables\Actions\ViewAction::make(),
//                     Tables\Actions\EditAction::make(),
//                     Tables\Actions\DeleteAction::make(),
//                     // ->actions([
//                 ]),

//             // ->bulkActions([
//             //     Tables\Actions\BulkActionGroup::make([
//             //         Tables\Actions\DeleteBulkAction::make(),
//             //     ]),
//             // ]),
//         ]);
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => Pages\ListClinics::route('/'),
//             // 'create' => Pages\CreateClinic::route('/create'),
//             'edit' => Pages\EditClinic::route('/{record}/edit'),
//         ];
//     }
// }
