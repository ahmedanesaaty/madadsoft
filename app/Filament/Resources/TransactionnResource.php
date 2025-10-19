<?php

namespace App\Filament\Resources;

use App\Filament\Resources;
use App\Filament\Resources\TransactionnResource\Pages;
use App\Models\wallet\Wallet_transaction;
use Bavix\Wallet\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionnResource extends Resource
{
    protected static ?string $model = Wallet_transaction::class;
    protected static ?string $navigationGroup = 'إدارة المحافظ';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'المعاملات';
    protected static ?string $modelLabel = 'معاملة';
    protected static ?string $pluralModelLabel = 'المعاملات';
    protected static ?int $navigationSort = 7;

    public static function getNavigationGroup(): ?string
    {
        return 'إدارة المحافظ';
    }

    public static function getNavigationLabel(): string
    {
        return trans('filament-wallet.messages.transactions.title');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('filament-wallet.messages.transactions.title');
    }

    public static function getLabel(): ?string
    {
        return trans('filament-wallet.messages.transactions.single');
    }

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WALLET);
    }

    public static function canViewAny(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WALLET);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\TextInput::make('uuid')
                    ->label(trans('filament-wallet.messages.transactions.columns.uuid'))
                        ->required()
                        ->maxLength(255)
                        ->disabled(),

                    Forms\Components\Select::make('wallet_id')
                        ->relationship('wallet', 'wallet_id')
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('type')
                    ->label(trans('filament-wallet.messages.transactions.columns.type'))
                        ->options([
                            'deposit' => 'Deposit',
                            'withdraw' => 'Withdraw'
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('amount')
                    ->label(trans('filament-wallet.messages.transactions.columns.amount'))
                        ->required()
                        ->numeric()
                        ->disabled(),

                    Forms\Components\Toggle::make('confirmed')
                    ->label(trans('filament-wallet.messages.transactions.columns.confirmed'))
                        ->required()
                        ->disabled(),

                    Forms\Components\KeyValue::make('meta')
                    // ->Size(ActionSize::Large)
                    // ->label(trans('filament-wallet::messages.transactions.columns.m'))
                        ->disabled(),
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
                    ->defaultSort('created_at', 'desc')
                    // ->columns([
        // //                 Tables\Columns\TextColumn::make('created_at')
        // //                     ->label(trans('filament-wallet::messages.transactions.columns.created_at'))
        // return $table
            ->columns([
                Tables\Columns\TextColumn::make('uuid')
                ->label(trans('filament-wallet.messages.transactions.columns.uuid'))
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('wallet.user.name')
                ->label(trans('filament-wallet.messages.transactions.columns.user'))
                    // ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('wallet.currency.currency_code')
                ->label(__("mada.currency.resource.code"))
                    // ->label('Currency')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('type')
                ->label(trans('filament-wallet.messages.transactions.columns.type'))
                    ->colors([
                        'success' => 'deposit',
                        'danger' => 'withdraw',
                    ]),

                Tables\Columns\TextColumn::make('amount')
                ->label(trans('filament-wallet.messages.transactions.columns.amount'))
                    ->money(fn($record) => $record->wallet->currency->currency_code)
                    // ->numeric()
                    ->sortable(),

                Tables\Columns\IconColumn::make('confirmed')
                ->label(trans('filament-wallet.messages.transactions.columns.confirmed'))
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label(trans('filament-wallet.messages.transactions.columns.created_at'))
                    ->sortable(),
                    // Tables\Columns\::make('meta')
                    // ->dateTime()
                    // ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                ->label(trans('filament-wallet.messages.transactions.columns.type'))
                    ->options([
                        'deposit' => 'Deposit',
                        'withdraw' => 'Withdraw'
                    ]),

                Tables\Filters\SelectFilter::make('wallet')
                    ->relationship('wallet', 'wallet_id'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListTransactionns::route('/'),
            // 'view' => Pages\ViewTransaction::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['wallet.user', 'wallet.currency']);
    }
}


//     protected static ?string $navigationIcon = 'heroicon-o-banknotes';
//     protected static ?string $cluster = CustomerSWalletClstr::class;

//     // public static function shouldRegisterNavigation(): bool
//     // {
//     //     return true;
//     // }
//     protected static ?int $navigationSort = 3;


//     // public static function getNavigationGroup(): ?string
//     // {
//     //     return trans('filament-wallet::messages.group'); // TODO: Change the autogenerated stub
//     // }

//     // public static function getNavigationLabel(): string
//     // {
//     //     return trans('filament-wallet::messages.transactions.title');
//     // }

//     // public static function getPluralLabel(): ?string
//     // {
//     //     return trans('filament-wallet::messages.transactions.title');
//     // }

//     // public static function getLabel(): ?string
//     // {
//     //     return trans('filament-wallet::messages.transactions.single');
//     // }

//     public static function form(Form $form): Form
//     {
//         return $form;
//     }

//     public static function table(Table $table): Table
//     {
//         return $table
//             ->defaultSort('created_at', 'desc')
//             ->columns([
//                 Tables\Columns\TextColumn::make('created_at')
//                     ->label(trans('filament-wallet::messages.transactions.columns.created_at'))
//                     ->dateTime()
//                     ->sortable(),

//                 Tables\Columns\TextColumn::make('payable.name')
//                     ->label(trans('filament-wallet::messages.transactions.columns.user'))
//                     ->searchable(),

//                 Tables\Columns\TextColumn::make('wallet.name')
//                     ->label(trans('filament-wallet::messages.transactions.columns.wallet'))
//                     ->numeric()
//                     ->sortable(),

//                 Tables\Columns\TextColumn::make('type')
//                     ->label(trans('filament-wallet::messages.transactions.columns.type'))
//                     ->badge()
//                     ->color(fn (Transaction $transaction) => $transaction->type === 'deposit' ? 'success' : 'danger'),

//                 Tables\Columns\TextColumn::make('amount')
//                     ->label(trans('filament-wallet::messages.transactions.columns.amount'))
//                     ->formatStateUsing(fn (Transaction $transaction) => (int) $transaction->amount )
//                     ->badge()
//                     ->color(fn (Transaction $transaction) => $transaction->amount > 0 ? 'success' : 'danger')
//                     ->sortable(),

//                 Tables\Columns\IconColumn::make('confirmed')
//                     ->label(trans('filament-wallet::messages.transactions.columns.confirmed'))
//                     ->boolean(),

//                 Tables\Columns\TextColumn::make('uuid')
//                     ->label(trans('filament-wallet::messages.transactions.columns.uuid'))
//                     ->searchable(),

//                 Tables\Columns\TextColumn::make('updated_at')
//                     ->dateTime()
//                     ->sortable()
//                     ->toggleable(isToggledHiddenByDefault: true),
//             ])
//             ->filters(filament('filament-wallet')->useAccounts ? [
//                Tables\Filters\SelectFilter::make('payable_id')
//                    ->label(trans('filament-wallet::messages.transactions.filters.accounts'))
//                     ->searchable()
//                     ->options(fn () => config('filament-accounts.model')::query()->pluck('name', 'id')->toArray())
//             ] : [])
//             ->bulkActions([
//                 Tables\Actions\BulkActionGroup::make([
//                     Tables\Actions\DeleteBulkAction::make(),
//                 ]),
//             ]);
//     }

//     public static function getRelations(): array
//     {
//         return [
//             //
//         ];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => Pages\ListTransactionns::route('/'),
//         ];
//     }
// }
