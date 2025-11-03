<?php

namespace App\Filament\App\Resources\Accounting\JournalEntryResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LineItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'lineItems';
    // public static function getTitle()
    // {
    //     return trans('transaction.debitAccounts');
    // }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('amount')
                ->label(__("transaction.amount"))
                ->default(1000.00)
                ->required(),
                Forms\Components\Select::make('account_id')
                ->label(__("transaction.account"))
                ->required()
                ->relationship('account', 'name')
                //->searchable()
                ,
                Forms\Components\TextInput::make('narration')
                ->label(__("transaction.narration"))
                ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('narration')
            ->columns([
              
                Tables\Columns\TextColumn::make('amount'),
                Tables\Columns\TextColumn::make('narration'),
                Tables\Columns\TextColumn::make('account.name'),

            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
