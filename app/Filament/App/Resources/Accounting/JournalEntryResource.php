<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\JournalEntryResource\Pages;
use App\Filament\App\Resources\Accounting\JournalEntryResource\RelationManagers;
use App\Models\Accounts\JournalEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use App\Models\Accounts\Currency;
use Illuminate\Support\Facades\Auth;
use App\Filament\Clusters\Accounting;
use Filament\Facades\Filament;


class JournalEntryResource extends Resource
 implements HasShieldPermissions
{
    use \App\Traits\TransactionTable;
    const POST_POLICY="post_transaction";
    protected static ?string $model = JournalEntry::class;
    // protected static ?string $cluster = Accounting::class;
    protected static ?int $navigationSort = 6;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // protected static ?string $navigationParentItem = 'Accounting';

    public static function getNavigationLabel(): string
    {
        return trans('transaction.navigation');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getPluralLabel(): string
    {
        return trans('transaction.label');
    }

    public static function getLabel(): string
    {
        return trans('transaction.single');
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
      //  dd("kkkkkkkkkkk");
    //   $query =parent::getEloquentQuery()->where('transaction_type','JN')
    //   ->whereNot('doc_type',15);
    //   dd($query->toSql());
        return parent::getEloquentQuery()->where('transaction_type','JN')
        //->where('doc_type',16);
        ->whereNot('doc_type',9);
       // ->WhereNull('doc_type');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make('debit Accounts')
                ->label(__("transaction.debitAccounts"))
                ->schema([
                    Forms\Components\Repeater::make('lineItems')
                    ->relationship('lineItems')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('amount')
                        ->label(__("transaction.amount"))
                        ->default(1000.00)
                        ->required(),
                        Forms\Components\Select::make('account_id')
                        ->label(__("transaction.account"))
                        ->required()
                        ->relationship('account', 'name')
                        // ->searchable()
                        ,
                        Forms\Components\TextInput::make('doc_id')
                        ->label(__("transfer.in.doc"))
                       // ->readOnly()
                        ->disabled()
                        ->maxLength(15),
                        Forms\Components\TextInput::make('narration')
                        ->label(__("transaction.narration"))

                        ->required(),


                    ])
                    // ->defaultItems(3)
                     ->minItems(1)
                  //  ->deletable(fn($state)=> collect($state)->count() ==2)
                  ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, $get, $set) {
                            $totalAmount = collect($state)->sum(fn ($item) => $item['amount']);
                            $set('total_debit', $totalAmount);
                        })
                    ->createItemButtonLabel(__("transaction.addAccount"))
                ])
                ->visibleOn('create')
               // ->visible(fn ($livewire): bool => $livewire instanceof CreateRecord)
                ,
                Forms\Components\TextInput::make('total_debit')
                ->label(__("transaction.totalAmount"))
                ->visibleOn('create')
                ->disabled(),
                Forms\Components\Fieldset::make('credit account')
                ->label(__("transaction.creditAccounts"))
                ->schema([
                    Forms\Components\Select::make('account_id')
                    ->required()
                    ->relationship('account', 'name')
                    // ->searchable()
                    ->label(__("transaction.mainAccount"))
                    ,
                    // Forms\Components\TextInput::make('main_account_amount')
                    // ->required()
                    // ->label(__("mada.transaction.resource.amount"))
                    // ->numeric()
                    // ->default(0.0000),
                    Forms\Components\Select::make('currency_id')
                    //   ->relationship('currency', 'name')
                       ->relationship('currency', 'name', function($query){
                      //  dd($query->toSql(),Currency::query()->toSql());
                        return $query->has('exchangeRates');
                       } )
                       ->default(fn() => Auth::user()->currentTeam->currency_id)
                       ->label(__("transaction.currency")),
                    // Forms\Components\Select::make('currency_id')
                    // ->relationship('currency', 'name')
                    // ->default(fn() => Auth::user()->entity->currency_id)
                    // ->label(__("transaction.currency")),
                    Forms\Components\Hidden::make('transaction_type')
                    // ->required()
                    // ->options(function(){
                    //     $types = config('ifrs.transactions'); // Assume you have roles defined in your config
                    //     return collect($types)->map(function ($type) {
                    //         return trans($type);
                    //     });
                    // })
                    ->default("JN"),
                    Forms\Components\DatePicker::make('transaction_date')
                    ->default(date(now()))
                    ->label(__("transaction.transactionDate"))

                        ->required(),
                    Forms\Components\TextInput::make('reference')
                    ->label(__("transaction.refernce"))
                        ->maxLength(255),
                   Forms\Components\Textarea::make('narration')
                   ->label(__("transaction.narration"))
                    ->required()
                    ->rows(2),

                // Forms\Components\Toggle::make('credited')
                // ->default(true)
                //     ->required(),
                // Forms\Components\Toggle::make('compound')
                // ->default(false)
                //     ->required(),

                ])
                ->columns(2)
                ,

                    // Forms\Components\Fieldset::make('total ')
                    // ->schema([
                    //     // ...
                    //     Forms\Components\TextInput::make('total_credit')
                    //     ->label('total credit')
                    //     ->disabled(),
                    //     Forms\Components\TextInput::make('total_debit')
                    //     ->label('total debit')
                    //     ->disabled(),

                    // ])

                // Forms\Components\TextInput::make('attachment_id')
                //     ->numeric(),
                // Forms\Components\TextInput::make('attachment_type')
                //     ->maxLength(191),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\LineItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'view' => Pages\ViewTransaction::route('/{record}'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
    public static function shouldRegisterNavigation(): bool
{
    // أخفِ العنصر من قائمة لوحة app فقط
    return Filament::getCurrentPanel()?->getId() !== 'app';
}


}
