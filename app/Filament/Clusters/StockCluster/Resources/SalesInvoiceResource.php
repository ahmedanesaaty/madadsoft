<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource\RelationManagers;
use App\Models\Invoices\SalesInvoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SalesInvoiceResource extends Resource
{
    protected static ?string $model = SalesInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    protected static ?int $navigationSort =32 ;

    public static function getNavigationLabel(): string
    {
        return trans('invoice.sales.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('invoice.sales.label');
    }

    public static function getLabel(): string
    {
        return trans('invoice.sales.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.salesGroup');
    }

    // public static function form(Form $form): Form
    // {
    //     return $form
    //         ->schema([
    //             Forms\Components\TextInput::make('invoice_type')
    //                 ->required()
    //                 ->numeric()
    //                 ->default(1),
    //             Forms\Components\TextInput::make('payment_type')
    //                 ->required()
    //                 ->numeric()
    //                 ->default(1),
    //             Forms\Components\Select::make('location_id')
    //                 ->relationship('location', 'name')
    //                 ->required(),
    //             Forms\Components\TextInput::make('party_id')
    //                 ->required()
    //                 ->numeric(),
    //             Forms\Components\Select::make('currency_id')
    //                 ->relationship('currency', 'name')
    //                 ->required(),
    //             Forms\Components\TextInput::make('transaction_id')
    //                 ->numeric(),
    //             Forms\Components\TextInput::make('stock_doc_id')
    //                 ->numeric(),
    //             Forms\Components\TextInput::make('note')
    //                 ->maxLength(191),
    //             Forms\Components\TextInput::make('invoice_amount')
    //                 ->required()
    //                 ->numeric()
    //                 ->default(0.00),
    //             Forms\Components\TextInput::make('tax_amount')
    //                 ->numeric()
    //                 ->default(0.00),
    //             Forms\Components\DatePicker::make('invoice_date')
    //                 ->required(),
    //         ]);
    // }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_type')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_type')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('location.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('party_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('transaction_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock_doc_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('note')
                    ->searchable(),
                Tables\Columns\TextColumn::make('invoice_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('invoice_date')
                    ->date()
                    ->sortable(),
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
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListSalesInvoices::route('/'),
            'create' => Pages\CreateSalesInvoice::route('/create'),
            'view' => Pages\ViewSalesInvoice::route('/{record}'),
            'edit' => Pages\EditSalesInvoice::route('/{record}/edit'),
        ];
    }
}
