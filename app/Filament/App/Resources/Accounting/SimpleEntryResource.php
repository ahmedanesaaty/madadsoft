<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\SimpleEntryResource\Pages;

use App\Models\Accounts\SimpleEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Illuminate\Support\Facades\Auth;
use App\Filament\Clusters\Accounting;
use Filament\Facades\Filament;


class SimpleEntryResource extends Resource
 implements HasShieldPermissions
{
    use \App\Traits\TransactionTable;
    const POST_POLICY="post_transaction";
    protected static ?string $model = SimpleEntry::class;
    // protected static ?string $cluster = Accounting::class;
    protected static ?int $navigationSort = 8;
    // protected static ?string $navigationParentItem = 'Accounting';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function getNavigationLabel(): string
    {
        return trans('transaction.SimpleEntry.navigation');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getPluralLabel(): string
    {
        return trans('transaction.SimpleEntry.label');
    }

    public static function getLabel(): string
    {
        return trans('transaction.SimpleEntry.single');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        // return    trans('mada.settingAccount');
        return    trans('mada.navGroups.accountEntry');

    }
    public static function getEloquentQuery(): Builder
    {
      //  dd("kkkkkkkkkkk");
        return parent::getEloquentQuery()->where('transaction_type','JN')
        ->where('doc_type',9);
      }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('lineItems.id'),
                Forms\Components\TextInput::make('lineItems.amount')
                ->label(__("transaction.amount"))
                //->default(1000.00)
                ->required(),
                Forms\Components\Select::make('currency_id')
             //   ->relationship('currency', 'name')
                ->relationship('currency', 'name', fn($query)=> $query->has('exchangeRates'))
                ->default(fn() => Auth::user()->currentTeam->currency_id)
                ->label(__("transaction.currency")),

                Forms\Components\DatePicker::make('transaction_date')
                ->default(date(now()))
                ->label(__("transaction.transactionDate"))
                    ->required(),
                    Forms\Components\Select::make('lineItems.account_id')
                    ->label(__("transaction.debitAccounts"))
                    ->required()
                    ->relationship('account', 'name')
                    // ->searchable()
                    ,
            Forms\Components\Select::make('account_id')
            ->required()
            ->relationship('account', 'name')
            // ->searchable()
            ->label(__("transaction.creditAccounts"))
            ,
            Forms\Components\Hidden::make('transaction_type')
            ->default("JN"),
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
            ->required()
            ,
            // Forms\Components\TextInput::make('lineItems.narration')
            // ->label(__("transaction.narration"))
            // ->required(),
            ])
            ->columns(3);
    }

    // public static function getRelations(): array
    // {
    //     return [
    //         RelationManagers\LineItemsRelationManager::class,
    //     ];
    // }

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
    // اخفِ “القيود البسيطة” من قائمة لوحة APP فقط
    return Filament::getCurrentPanel()?->getId() !== 'app';
}


}
