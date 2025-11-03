<?php

namespace App\Traits;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

trait EntityAdminUserResourceTrait
{
    //
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                ->required()
                ->label(trans('filament-users::user.resource.name')),
                Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->label(trans('filament-users::user.resource.email')),
                Forms\Components\TextInput::make('password')
                ->label(trans('filament-users::user.resource.password'))
                ->password()
                ->maxLength(255),
                // ->dehydrateStateUsing(static function ($state) use ($form) {
                //     return !empty($state)
                //             ? Hash::make($state)
                //             : User::find(Auth::user()->id)?->password;
                // }),
                Forms\Components\Select::make('entity_id')
                ->relationship('entity', 'name')
                ->label(fn()=>static::$model::USER_TYPE==2 ?__('mada.companyUser.company'):__('mada.branchUser.company'))
              //  ->label(trans('mada.user.company'))
                ->required(),
                // Forms\Components\Select::make('roles')
                //         ->multiple()
                //         ->preload()
                //         ->relationship('roles', 'name')
                //         ->label(trans('filament-users::user.resource.roles'))
                // Forms\Components\TextInput::make('security_level')
                //     ->required()
                //     ->numeric()
                //     ->default(1),
                // if (config('filament-users.shield') && class_exists(\BezhanSalleh\FilamentShield\FilamentShield::class)) {
                //     $rows[] = ;
                // }
            ]
        );
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                // Tables\Columns\TextColumn::make('email_verified_at')
                //     ->dateTime()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('entity.name')
                    ->numeric()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('destroyed_at')
                //     ->dateTime()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('security_level')
                //     ->numeric()
                //     ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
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
