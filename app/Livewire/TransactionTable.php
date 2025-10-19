<?php


namespace App\Livewire;

use Livewire\Component;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Models\Accounts\Account;
use App\Models\Accounts\Currency;

use App\Models\Accounts\Transaction;
// use Illuminate\Database\Eloquent\Builder;
use IFRS\Reports\AccountStatement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Illuminate\Support\Facades\Auth;

class TransactionTable extends Component implements HasForms, HasTable
{

    use InteractsWithTable;
    use InteractsWithForms;

    public ?string $account = null;
    public ?string $currency = null;
    public ?string $entity = null;
    public ?string $from_date = null;
    public ?string $to_date = null;
    public $transactions;
    public $info;
    public $balance = 0;


    protected function getTableQuery()
    {
      //  dd([$this->from_date,$this->to_date]);
        $transactionsTable = config('ifrs.table_prefix') . 'transactions';
        $ledgerTable = config('ifrs.table_prefix') . 'ledgers';
       
           // $query =$account->transactionsReportQuery($this->from_date,$this->to_date,$this->currency);
      

        
           $query=    Transaction::query()
            ->join($ledgerTable, function ($join) use($transactionsTable, $ledgerTable) {
                $join->on($transactionsTable . '.id', '=', 'transaction_id')
                     ->where($ledgerTable.'.post_account', '=', $this->account);
                   //  ->where($ledgerTable.'.entry', '>', now()->subDays(30));
            })
            ->select(
                $transactionsTable . '.id',
                $transactionsTable . '.transaction_date',
                $transactionsTable . '.transaction_no',
                $transactionsTable . '.reference',
                $transactionsTable . '.transaction_type',
                $transactionsTable . '.credited',
                $transactionsTable . '.currency_id',
                $transactionsTable . '.entity_id',
                $transactionsTable . '.narration',
                $transactionsTable . '.doc_type',

               // $ledgerTable. '.amount as ledger_amount',
                DB::raw("CASE WHEN entry_type = 'D' THEN amount/rate ELSE 0 END AS debit"),
                DB::raw("CASE WHEN entry_type = 'C' THEN amount/rate ELSE 0 END AS credit"),
                DB::raw('0 as bal'),

                
                // $ledgerTable. '.entry_type',
            )
            ->when( $this->from_date, fn($query, $term) => $query->where( $ledgerTable .'.created_at', '>=', "{$term}"))
            ->when( $this->to_date, fn($query, $term) => $query->where( $ledgerTable .'.created_at', '<=',  "{$term}" ))
            ->when( $this->currency, fn($query, $term) => $query->where( $transactionsTable .'.currency_id',  $term))
            ->when( $this->entity, fn($query, $term) => $query->where( $transactionsTable .'.entity_id',  $term))
           ->distinct()
            ->with(['currency:id,name','entity:id,name']);

        //    dd($query->toSql());
            return  $query;
           
    }

    public function mount($account,$from_date,$to_date,$currency)
    {
        //  $report= new AccountStatement($account,$currency,$from_date,$to_date);
       // $this->balance

       
         $acc = Account::where('id',$account)->first();
         $currency =Currency::where('id',$currency)->first();
         if($from_date)
         {
            $balances= $acc->currentBalance(null,Carbon::parse($to_date),$currency);

          $this->balance = $balances[$currency];

         }
         $this->info= (object)[
          "Account" => $acc->name,
          "Currency" =>  $currency->name,
       //   "Entity" => $entity->name,
          // "Period" => $this->period,
          // "Balances" => $this->balances,
          // "Transactions" => $this->transactions
      ];
          

    //    dd( $this->balance,$to_date);

        // dd($report->getTransactions());
       //  return $report->Transactions;
      //   dd($account);
        // $transactions=$report->getTransactions();
        // $this->info=$report->attributes();
        //dd($this->info);
    }

   
    
    public function table(Table $table): Table
    {
        return $table
            ->query(fn()=>$this->getTableQuery())
            
            ->columns([
                Tables\Columns\TextColumn::make('debit')
               ->formatStateUsing(fn (string $state): string => number_format($state, 0)) 
              //  ->formatStateUsing(function($record): string{ return $record->entry_type=='D'? number_format($record->ledger_amount, 2):0;} ) 

                ->label(__("report.statement.debit")),
                Tables\Columns\TextColumn::make('credit')
                ->formatStateUsing(fn (string $state): string => number_format($state, 0)) 

                //->formatStateUsing(fn ($record): string => $record->entry_type=='C'?number_format($record->ledger_amount, 2):0) 

                ->label(__("report.statement.credit")),
                Tables\Columns\TextColumn::make('bal')
                ->formatStateUsing(function ($record) {
                    $this->balance += $record->credit;
                    $this->balance -= $record->debit;

                    return number_format($this->balance,0);
                }) ->label(__("transaction.balance")),
                Tables\Columns\TextColumn::make('currency.name')
                ->label(__("report.statement.currency")),
                Tables\Columns\TextColumn::make('entity.name')
                ->label(__("transfer.in.entity"))
                ->visible(fn()=>Auth::user()->user_type==2),
                Tables\Columns\TextColumn::make('transaction_date')
                ->formatStateUsing(fn (string $state): string =>Carbon::parse($state)->toFormattedDateString()) 

                ->label(__("transaction_date")),
                Tables\Columns\TextColumn::make('doc_type')
                ->formatStateUsing(fn (string $state): string =>self::doc_type($state)) 
                ->label(__("transaction.docType")),
                Tables\Columns\TextColumn::make('transaction_no')
                ->label(__("transaction.transactionNo")),
                Tables\Columns\TextColumn::make('reference')
                ->label(__("transaction.reference")),
                // Tables\Columns\TextColumn::make('transaction_type')
                // ->formatStateUsing(fn (string $state): string =>Transaction::getType($state)) 
                // ->label(__("transaction.transactionType")),
              


                Tables\Columns\TextColumn::make('narration')
                ->label(__("transaction.narration")),
                // Tables\Columns\TextColumn::make('amount')
                // ->label(__("amount")),
                // Tables\Columns\TextColumn::make('entry_type')
                // ->label(__("entry_type")),
                // Tables\Columns\TextColumn::make('rate')
                // ->label(__("rate")),
                // Tables\Columns\TextColumn::make('transaction_date')
                // ->label(__("transaction_date")),

    
            ]);
    }
    
    protected static function doc_type($type)
    {
      if($type >10)
      return ' ';
      $types = config('mada.doc_types'); // Assume you have roles defined in your config
      return trans('mada.docTypes.'.$types[$type]);
    }

    public function render()
    {
        return view('livewire.transaction-table');
    }
}
