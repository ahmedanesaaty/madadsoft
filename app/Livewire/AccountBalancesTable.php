<?php

namespace App\Livewire;

use Livewire\Component;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Forms\Form;


use App\Models\Accounts\Ledger;
 use Illuminate\Database\Eloquent\Builder;
//use Illuminate\Database\Query\Builder;

use Illuminate\Support\Facades\DB;
use App\Models\Accounts\Account;
use Illuminate\Support\Facades\Auth;

class AccountBalancesTable extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;


    public ?string $account = null;
    public ?string $currency = null;
    public ?string $entity = null;
    public ?string $from_date = null;
    public ?string $to_date = null;


    protected function getTableQuery(): Builder
    {
        // Subquery to calculate total orders for each customer

       // dd([$this->account,$this->currency,$this->from_date,$this->to_date]);
        $DebitSubquery =  Ledger::query()->select('post_account' ,'currency_id' ,DB::raw('sum(amount/rate) as debit'))
                    ->groupBy('post_account' ,'currency_id')
                  

                    ->where('entry_type','=','D')
                    ->when( $this->account, fn($query, $term) => $query->where('post_account', $term))
                    ->when( $this->currency, fn($query, $term) => $query->where('currency_id', $term))
                  //  ->when( $this->entity, fn($query, $term) => $query->where('entity_id', $term))
                    ->when( $this->from_date, fn($query, $term) => $query->where( 'created_at', '>=',  "{$term}"))
                    ->when( $this->to_date, fn($query, $term) => $query->where('created_at', '<=',  "{$term}"))
                  //  ->having('debit', '>=', 1)
                    ;
                    //$this->tableQuery = InTransfer::query()->whereState('state',Approved::class)->when( $this->express, fn($query, $term) => $query->where('express', "{$term}"))
// Subquery to calculate the average order value for each customer
        $CreditSubquery =  Ledger::query()->select('post_account' ,'currency_id' ,DB::raw('sum(amount/rate) as credit'))
                    ->groupBy('post_account' ,'currency_id')


                    ->where('entry_type','=','C')
                    ->when( $this->account, fn($query, $term) => $query->where('post_account', $term))
                    ->when( $this->currency, fn($query, $term) => $query->where('currency_id', $term))
                   // ->when( $this->entity, fn($query, $term) => $query->where('entity_id', $term))
                    ->when( $this->from_date, fn($query, $term) => $query->where('created_at', '>=',  "{$term}"))
                    ->when( $this->to_date, fn($query, $term) => $query->where( 'created_at', '<=',  "{$term}"))



                                            $tableQuery   =    Ledger::query()->select('ifrs_ledgers.post_account' ,'ifrs_ledgers.currency_id','ifrs_ledgers.entity_id',
                                                DB::raw("CASE WHEN (credit_sub.credit - debit_sub.debit )> 0 THEN credit_sub.credit - debit_sub.debit ELSE 0 END AS credit"),
                                                DB::raw("CASE WHEN (credit_sub.credit - debit_sub.debit )< 0 THEN debit_sub.debit - credit_sub.credit ELSE 0 END AS debit"),

                                              
//  'debit_sub.debit','credit_sub.credit'
                                        )
                                        ->groupBy('ifrs_ledgers.post_account' ,'ifrs_ledgers.currency_id','ifrs_ledgers.entity_id','debit','credit')
                                     //   ->distinct()
                                        //->when( $this->account, fn($query, $term) => $query->where('ifrs_ledgers.post_account', $term))
                                       // ->when( $this->currency, fn($query, $term) => $query->where('ifrs_ledgers.currency_id', $term))

                                          ->with(['postAccount:id,name','currency:id,name','entity:id,name'])
      
                ->orderBy('ifrs_ledgers.post_account', 'asc')
                    ->joinSub($DebitSubquery, 'debit_sub', function ($join) {
                           $join->on('ifrs_ledgers.post_account', '=', 'debit_sub.post_account')
                           ->on('ifrs_ledgers.currency_id', '=', 'debit_sub.currency_id');
                       })

                    ->joinSub($CreditSubquery, 'credit_sub', function ($join) {
                        $join->on('ifrs_ledgers.post_account', '=', 'credit_sub.post_account')
                        ->on('ifrs_ledgers.currency_id', '=', 'credit_sub.currency_id');
                       });



        return  $tableQuery;
    }
    public function getTableRecordKey($record): string
{
     return (string) $record->post_account.$record->currency_id;
   // return $record->keyid;
}

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            
            ->columns([
               
                Tables\Columns\TextColumn::make('debit')
                ->formatStateUsing(fn (string $state): string => number_format($state, 2)) 
                ->label(__("report.statement.debit")),
                Tables\Columns\TextColumn::make('credit')
                ->formatStateUsing(fn (string $state): string => number_format($state, 2)) 

                ->label(__("report.statement.credit"))
                    
                    ,
                // Tables\Columns\TextColumn::make('currency_id')
                // ->label(__("transfer.in.currency"))
                //     //->sortable()
                //     ,
                    Tables\Columns\TextColumn::make('currency.name')
                    ->label(__("report.statement.currency")),
                    Tables\Columns\TextColumn::make('postAccount.name')
                    ->label(__("report.statement.account")),
          
                Tables\Columns\TextColumn::make('entity.name')
                 ->label(__("transfer.in.entity"))
                 ->visible(fn()=>Auth::user()->user_type==2)
                    
            
            ])
                     ;
    }

    public function render()
    {
        return view('livewire.account-balances-table');
    }
}
