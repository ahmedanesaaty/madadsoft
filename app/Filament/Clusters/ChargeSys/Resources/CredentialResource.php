<?php

namespace App\Filament\Clusters\ChargeSys\Resources;
use App\Filament\Clusters\ChargeSys;
use App\Filament\Clusters\ChargeSys\Resources\CredentialResource\Pages;
use App\Models\recharge\Credential;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CredentialResource extends Resource
{
    protected static ?string $model = Credential::class;
    protected static ?string $cluster = ChargeSys::class;

    public static function getNavigationLabel(): string
    {
        return trans('recharge.crdential.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('recharge.crdential.label');
    }

    public static function getLabel(): string
    {
        return trans('recharge.crdential.single');
    }
    protected static ?string $navigationIcon = 'heroicon-o-key';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('userid')
                    ->required()
                    ->label(__("recharge.crdential.resource.userId"))
                    ->maxLength(255),
                Forms\Components\TextInput::make('username')
                    ->required()
                    ->label(__("recharge.crdential.resource.Username"))
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                ->label(__("recharge.crdential.resource.password"))
                    ->required()
                    ->password()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('userid')
                ->label(__("recharge.crdential.resource.userId")),
                              Tables\Columns\TextColumn::make('username')
                              ->label(__("recharge.crdential.resource.userId")),
                                              Tables\Columns\TextColumn::make('created_at')

                    ->dateTime(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListCredentials::route('/'),
            'create' => Pages\CreateCredential::route('/create'),
            'edit' => Pages\EditCredential::route('/{record}/edit'),
        ];
    }
}
