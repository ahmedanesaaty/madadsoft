<?php

namespace App\Traits\Stocks;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
trait PartyResourceTrait
{
    //
    public static function getNavigationLabel(): string
    {
        return trans(static::$lng.'navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans(static::$lng.'label');
    }

    public static function getLabel(): string
    {
        return trans(static::$lng.'single');
    }
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label(__(static::$lng.'name'))
                    ->maxLength(191),
                Forms\Components\TextInput::make('contact_name')
                ->label(__(static::$lng.'contactName'))
                    ->maxLength(191),
                Forms\Components\TextInput::make('contact_phone')
                    ->tel()
                    ->required()
                    ->label(__(static::$lng.'mobile'))
                    ->maxLength(191),
                Forms\Components\TextInput::make('address')
                ->label(__(static::$lng.'address'))
                    ->maxLength(191),
                Forms\Components\Select::make('account_id')
                    ->required()
                    ->label(__(static::$lng.'account'))
                    ->relationship("account","name"),
                Forms\Components\TextInput::make('taxNo')
                    ->required()
                    ->label(__(static::$lng.'taxNo'))
                    ->maxLength(191)
                    ->unique('parties', 'taxNo', ignorable: fn ($record) => $record)
                    ->validationMessages([
                        'unique' => __('validation.unique', ['attribute' => __(static::$lng.'taxNo')]),
                    ]),
                Forms\Components\TextInput::make('crn')
                ->label(__(static::$lng.'crn'))
                    ->maxLength(191),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->label(__(static::$lng.'name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_name')
                ->label(__(static::$lng.'contactName'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_phone')
                ->label(__(static::$lng.'mobile'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
                ->label(__(static::$lng.'address'))
                ->searchable(),
                Tables\Columns\TextColumn::make('account.name')
                ->label(__(static::$lng.'account'))
                ->sortable(),
                Tables\Columns\TextColumn::make('taxNo')
                ->label(__(static::$lng.'taxNo'))
                ->searchable(),
                Tables\Columns\TextColumn::make('crn')
                ->label(__(static::$lng.'crn'))
                ->searchable(),
              
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

}
