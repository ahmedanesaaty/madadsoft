<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\CashSaleResource\Pages;
use App\Filament\App\Resources\Accounting\CashSaleResource\RelationManagers;
use App\Models\Accounts\CashSale;
use App\Models\Accounts\Account;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use IFRS\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use App\Filament\Clusters\Accounting;
use Filament\Facades\Filament;

class CashSaleResource extends Resource
implements HasShieldPermissions
{
    use \App\Traits\TransactionTable;
    const POST_POLICY="post_cash::sale";


    protected static ?string $model = CashSale::class;
    // protected static ?string $cluster = Accounting::class;
    // protected static ?string $navigationParentItem = 'Accounting';

    protected static ?int $navigationSort = 1;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationLabel(): string
    {
        return trans('transaction.cashSale.navigation');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getPluralLabel(): string
    {
        return trans('transaction.cashSale.label');
    }

    public static function getLabel(): string
    {
        return trans('transaction.cashSale.single');
    }
public static function getNavigationGroup(): ?string
{
    if (Filament::getCurrentPanel()?->getId() === 'app') {
        return null;
    }
    return trans('mada.navGroups.accountEntry');
}

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('transaction_type','CS');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Fieldset::make('credit account')
                // ->label(__("transaction.cashPurchase.creditAccounts"))
                ->schema([
                    Forms\Components\Hidden::make('lineItems.id'),
                    Forms\Components\TextInput::make('lineItems.amount')
                    ->label(__("transaction.amount"))
                    ->numeric()
                    ->required(),
                    Forms\Components\Select::make('currency_id')
                    ->relationship('currency', 'name', fn($query)=> $query->has('exchangeRates'))
                    ->default(fn() => Auth::user()->currentTeam->currency_id)
                    ->label(__("transaction.currency")),
                    Forms\Components\Select::make('lineItems.account_id')
                    ->label(__("transaction.account"))
                    ->required()
                    ->options(fn() => Account::whereNot('account_type','    ')->pluck('name','id'))
                   // ->relationship('account', 'name')
                    ,


                    // Forms\Components\Hidden::make('credited')
                    // ->default(true),

                    Forms\Components\Select::make('account_id')
                    ->required()
                    ->relationship('account', 'name')
                    ->label(__("transaction.cashSale.mainAccount"))
                    ,
                    // Forms\Components\TextInput::make('main_account_amount')
                    // ->required()
                    // ->label(__("mada.transaction.resource.amount"))
                    // ->numeric()
                    // ->default(0.0000),

                    // Forms\Components\Select::make('transaction_type')
                    // ->required()
                    // ->options(function(){
                    //     $types = config('ifrs.transactions'); // Assume you have roles defined in your config
                    //     return collect($types)->map(function ($type) {
                    //         return trans($type);
                    //     });
                    // })
                    // ->default("JN"),
                    Forms\Components\DatePicker::make('transaction_date')
                    ->default(date(now()))
                    ->label(__("transaction.transactionDate"))

                        ->required(),
                    Forms\Components\TextInput::make('reference')
                    ->label(__("transaction.refernce"))
                        ->maxLength(255),
                        Forms\Components\TextInput::make('doc_id')
                        ->label(__("transfer.in.doc"))
                       // ->readOnly()
                        ->disabled()
                        ->maxLength(15),
                        Forms\Components\TextInput::make('narration')
                        ->label(__("transaction.narration"))
                        //->rows(2)
                    //->columnSpanFull()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state,$set) {
                            //         $totalAmount = collect($state)->sum(fn ($item) => $item['amount']);
                                $set('lineItems.narration',$state);
                            })
                        ->required(),
                        Forms\Components\Hidden::make('lineItems.narration')
                ])
                ->columns(3)
                ,


                                     ]);
    }

    // public static function form(Form $form): Form
    // {
    //     return $form
    //         ->schema([

    //                 Forms\Components\Repeater::make('lineItems')
    //                 ->relationship('lineItems')
    //                 ->columnSpanFull()
    //                 ->label(__("transaction.cashSale.creditAccounts"))
    //                 ->columns(2)
    //                 ->schema([
    //                     Forms\Components\Select::make('account_id')
    //                     ->label(__("transaction.account"))
    //                     ->required()
    //                     ->relationship('account', 'name')
    //                     ,
    //                     Forms\Components\TextInput::make('amount')
    //                     ->label(__("transaction.amount"))
    //                     ->numeric()
    //                     ->required(),

    //                     Forms\Components\Hidden::make('credited')
    //                     ->default(true),
    //                     Forms\Components\Textarea::make('narration')
    //                     ->label(__("transaction.narration"))
    //                     ->rows(2)
    //                     ->columnSpanFull()
    //                     ->live(onBlur: true)
    //                     ->afterStateUpdated(function ($state,$set) {
    //                         //         $totalAmount = collect($state)->sum(fn ($item) => $item['amount']);
    //                             $set('../../narration',$state);
    //                         })
    //                     ->required(),
    //                 ])
    //                 ->addable(false)
    //                 ->deletable(false)
    //                 // ->defaultItems(3)
    //                 // ->minItems(1)
    //               //  ->deletable(fn($state)=> collect($state)->count() ==2)
    //                 // ->reactive()
    //                 //     ->afterStateUpdated(function ($state, $get, $set) {
    //                 //         $totalAmount = collect($state)->sum(fn ($item) => $item['amount']);
    //                 //         $set('lineItems', [
    //                 //             ['narration' => 'en', 'title' => ''],
    //                 //         ]);
    //                 //     })
    //                 ->createItemButtonLabel(__("transaction.addAccount"))
    //             ,

    //             Forms\Components\Fieldset::make('credit account')
    //             ->label(__("transaction.cashSale.debitAccounts"))
    //             ->schema([
    //                 Forms\Components\Select::make('account_id')
    //                 ->required()
    //                 ->relationship('account', 'name')
    //                 ->label(__("transaction.cashSale.mainAccount"))
    //                 ,
    //                 // Forms\Components\TextInput::make('main_account_amount')
    //                 // ->required()
    //                 // ->label(__("mada.transaction.resource.amount"))
    //                 // ->numeric()
    //                 // ->default(0.0000),
    //                 Forms\Components\Select::make('currency_id')
    //                 ->relationship('currency', 'name')
    //                 ->default(fn() => Auth::user()->entity->currency_id)
    //                 ->label(__("transaction.currency")),
    //                 // Forms\Components\Select::make('transaction_type')
    //                 // ->required()
    //                 // ->options(function(){
    //                 //     $types = config('ifrs.transactions'); // Assume you have roles defined in your config
    //                 //     return collect($types)->map(function ($type) {
    //                 //         return trans($type);
    //                 //     });
    //                 // })
    //                 // ->default("JN"),
    //                 Forms\Components\DatePicker::make('transaction_date')
    //                 ->default(date(now()))
    //                 ->label(__("transaction.transactionDate"))

    //                     ->required(),
    //                 Forms\Components\TextInput::make('reference')
    //                 ->label(__("transaction.refernce"))
    //                     ->maxLength(255),
    //                Forms\Components\Textarea::make('narration')
    //                ->label(__("transaction.narration"))
    //                 ->required()
    //                 // ->afterStateUpdated(function ($state,$set) {
    //                 //     $totalAmount = collect($state)->sum(fn ($item) => $item['amount']);
    //                 //     $set('total_debit', $totalAmount);
    //                 // })
    //                 ->rows(2)
    //                 ->columnSpanFull(),
    //             ])
    //             ->columns(2)
    //             ,
    //                    ]);
    // }

    public static function getPages(): array
    {
        return [
           // 'index' => Pages\ManageCashSales::route('/'),
		   'index' => Pages\ListCashSales::route('/'),
            'create' => Pages\CreateCashSale::route('/create'),
            'view' => Pages\ViewCashSale::route('/{record}'),
            'edit' => Pages\EditCashSale::route('/{record}/edit'),
        ];
    }

    
    public static function shouldRegisterNavigation(): bool
{
    return Filament::getCurrentPanel()?->getId() !== 'app';
}

}
