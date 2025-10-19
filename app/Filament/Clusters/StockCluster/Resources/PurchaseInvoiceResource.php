<?php

namespace App\Filament\Clusters\StockCluster\Resources;

use App\Filament\Clusters\StockCluster;
use App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource\Pages;
use App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource\RelationManagers;
use App\Models\Invoices\PurchaseInvoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PurchaseInvoiceResource extends Resource
{
    protected static ?string $model = PurchaseInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = StockCluster::class;
    protected static ?int $navigationSort =32 ;

    public static function getNavigationLabel(): string
    {
        return trans('invoice.purchase.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('invoice.purchase.label');
    }

    public static function getLabel(): string
    {
        return trans('invoice.purchase.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.purchaseGroup');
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
    //             Forms\Components\Select::make('party_id')
    //                 ->relationship('party', 'name')
    //                 ->required(),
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
                Tables\Columns\TextColumn::make('party.name')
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
            'index' => Pages\ListPurchaseInvoices::route('/'),
            'create' => Pages\CreatePurchaseInvoice::route('/create'),
            'view' => Pages\ViewPurchaseInvoice::route('/{record}'),
            'edit' => Pages\EditPurchaseInvoice::route('/{record}/edit'),
        ];
    }
}
