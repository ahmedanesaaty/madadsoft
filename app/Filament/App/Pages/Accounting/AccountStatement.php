<?php

namespace App\Filament\App\Pages\Accounting;
use App\Reports\TrialBalance;
use App\Reports\BalanceSheet;
use App\Filament\Clusters\Accounting;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use App\Models\Accounts\Account;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;

use App\Models\Accounts\Currency;
use Illuminate\Database\Eloquent\Builder;

use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\Alignment;
use Carbon\Carbon;
use Filament\Support\Enums\VerticalAlignment;
use App\Traits\SettingPageAuthTrait;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class AccountStatement extends Page  implements HasForms
{
    protected static string $view = 'filament.clusters.accounting.pages.account-statement';


    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    // protected static ?string $cluster = Accounting::class;
    public ?string $account = null;
    public ?string $currency = null;
    public ?string $entity = null;
    public ?string $from_date = null;
    public ?string $to_date = null;
    public  ?bool $showTable =false;
    public ?bool $is_detail=false;

    use InteractsWithForms;
    use SettingPageAuthTrait;

    protected static ?int $navigationSort = 20;
    // public static function shouldRegisterNavigation(): bool
    // {
    //     return true;
    //     // return auth()->user()->user_type != 3;
    // }

    public static function getNavigationLabel(): string
    {
        return trans('report.statement.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('report.statement.label');
    }

    public static function getLabel(): string
    {
        return trans('report.statement.single');
    }
    public function getTitle(): string
    {
        return trans('report.statement.single');
        }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return    trans('mada.navGroups.reports');
    }



    public function form(Form $form): Form
{
   // dd(Account::query()->toSql());
   //dd(\Auth::user()->entity,\Auth::user());
//    $trialBalance = new BalanceSheet();

//    $trialBalance->toString();
//    dd($trialBalance->toString());
  // dd($trialBalance->getSections(),$trialBalance->attributes());
    return $form
        ->schema([
            Forms\Components\Fieldset::make(__('report.statement.search'))
            ->schema([

                Forms\Components\Select::make('account')
                ->placeholder(__('report.statement.allAccount'))
                ->label(__("transfer.in.account"))
                ->options(fn()=> Account::pluck('name','id'))
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state) {
                   $this->showTable=false;
                })
              //  ->relationship('account', 'name',


                // ->searchable()
                // ->preload()
                ,
                Forms\Components\Select::make('currency')
                ->options(fn()=>Currency::pluck('name','id'))
              //  ->relationship('currency', 'name')
               // ->default(fn() => Auth::user()->entity->currency_id)
                ->label(__("transfer.in.currency"))
                ->placeholder(__('report.statement.allCurrency'))
                ->live(onBlur: true)
                ->afterStateUpdated(fn($state)=> $this->showTable=false),
            //     Forms\Components\Select::make('entity')

            //     ->options(function () {
            //        return Branch::pluck('name', 'id')->toArray();
            //         // ->where("company_id", Auth::user()->entity->company_id)->get();

            //        // dd( $branches);
            //    //   return [Auth::user()->entity->id => __("mada.account.allBranchs"),...$branches];

            //         })
            //         ->live(onBlur: true)
            //     ->afterStateUpdated(function ($state) {
            //        $this->showTable=false;
            //     })
            //         // ->relationship("branch",'name')
            //       //  ->disablePlaceholderSelection()
            //       ->placeholder(__("mada.account.allBranchs"))
            //         ->visible(fn()=>Auth::user()->user_type==2)
            //         ->label(__("mada.account.resource.entity")),
                Forms\Components\DatePicker::make('from_date')
           //     ->default(date(now()))
                // ->locale('ar')
                // ->disabledOn('edit')
                ->label(__("report.statement.fromDate"))
          //  ->required()
            ,


            Forms\Components\DatePicker::make('to_date')
             ->default(date(now()))
            // ->locale('ar')
            // ->disabledOn('edit')

           // ->disabled(fn($get)=> $get('account')==null || $get('currency')==null)
            ->label(__("report.statement.toDate"))
        //->required()
        ,
        Forms\Components\Toggle::make('is_detail')
        ->label(__("report.statement.isDetail"))
        ->disabled(function ($get) {
            return is_null($get('account')) || is_null($get('currency'));
        })
       // ->inline(false)
        ,
        Forms\Components\Actions::make([
            Forms\Components\Actions\Action::make('Submit')
            ->action('submitForm')
                ->label(__('report.statement.search'))
                ->color('primary')
              //  ->disabled($this->showTable)

               // ->size(ActionSize::Medium)
        ])->alignment(Alignment::Start)


        ->verticalAlignment(VerticalAlignment::End)

            ]) ->columns(3)

        ])
    //    ->statePath('data')

      //  ->model(auth()->user())
      ;
}
// protected function getTableQuery(): Builder
// {
//     //dd([$this->receipt_name,$this->express]);
//     if($this->account)
//     {
//         $account=Account::where('id',$this->account)->first();
//         $query =$account->transactionsReportQuery($this->from_date,$this->to_date,$this->currency);

//         return  $query;

//     }
//     Account::query();


// }

// public function table(Table $table): Table
// {
//     return $table
//         ->query($this->getTableQuery())

//         ->columns([
//             Tables\Columns\TextColumn::make('transaction_date')
//             ->label(__("transaction_date")),
//             Tables\Columns\TextColumn::make('transaction_no')
//             ->label(__("transaction_no")),
//             Tables\Columns\TextColumn::make('reference')
//             ->label(__("reference")),
//             Tables\Columns\TextColumn::make('transaction_type')
//             ->label(__("transaction_type")),
//             Tables\Columns\TextColumn::make('narration')
//             ->label(__("narration")),
//             Tables\Columns\TextColumn::make('amount')
//             ->label(__("amount")),
//             Tables\Columns\TextColumn::make('entry_type')
//             ->label(__("entry_type")),
//             Tables\Columns\TextColumn::make('rate')
//             ->label(__("rate")),
//             // Tables\Columns\TextColumn::make('transaction_date')
//             // ->label(__("transaction_date")),


//         ]);
// }
// $transactionsTable . '.id',
// $transactionsTable . '.transaction_date',
// $transactionsTable . '.transaction_no',
// $transactionsTable . '.reference',
// $transactionsTable . '.transaction_type',
// $transactionsTable . '.credited',
// $transactionsTable . '.narration',
// $ledgerTable . '.rate',
// $ledgerTable . '.amount',
// $ledgerTable . '.entry_type',
// $ledgerTable . '.post_account',

    public function submitForm()
    {
        // Handle form submission
        $data = $this->form->getState();
// dd($data );
        $this->account=$data['account']??null;
        $this->from_date=$data['from_date']??null;
        $this->to_date=$data['to_date']??null;
        $this->currency=$data['currency']??null;
        $this->entity=$data['entity']??null;
        $this->is_detail=$data['is_detail']??false;
        $this->showTable=true;
      // dd($data);
    }
}
