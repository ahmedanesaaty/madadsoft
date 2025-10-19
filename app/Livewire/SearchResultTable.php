<?php

namespace App\Livewire;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;
use Filament\Forms\Form;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\HtmlString;


use Filament\Support\Enums\VerticalAlignment;

use Illuminate\Support\Facades\Auth;

use Filament\Infolists\Components\TextEntry;
use App\Livewire\TransferInfoList;
use Filament\Notifications\Notification;

use App\Models\States\Approved;
use App\Models\States\Paid;


use App\Models\Accounts\Account;
use Filament\Forms\Get;

use App\Models\InTransfer;
use App\Models\PayTransfer;
use App\Forms\PayTransferForm;


class SearchResultTable extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;
    public  ?bool $isExport =false;
    public ?string $receipt_name="";
    public ?string $express="";
    protected $tableQuery;


    public function mount($isExport,$express,$receipt_name): void
    {
        $this->isExport=$isExport;
        $this->express=$express;
        $this->receipt_name=$receipt_name;
      
    }
    

    protected function getTableQuery(): Builder
    {
        //dd([$this->receipt_name,$this->express]);
        $this->tableQuery = InTransfer::query()->withoutGlobalScope("App\Models\Scopes\EntityScope")->whereState('state',Approved::class)->when( $this->express, fn($query, $term) => $query->where('express', "{$term}"))
        ->when( $this->receipt_name, fn($query, $term) => $query->where('receipt_name', 'like', "%{$term}%"));

    //   //  $query = $this->tableQuery ?? InTransfer::query();
    //    session()->flash('message', 'get table query444'.  $this->tableQuery->toRawSql());
      // dd( $this->tableQuery->toRawSql());
        return  $this->tableQuery;

    // if($this->express)
    //     {
    //         $this->tableQuery =  InTransfer::query()->when($this->express, fn($query, $term) => $query->where('express', "{$term}"));
    //         session()->flash('message', 'get table query000'.  $this->tableQuery->toRawSql());
    //         dd( "22222".$this->tableQuery->toRawSql());
    
    //     }
    //     else
    //     {
    //         $this->tableQuery =  InTransfer::query()->when( $this->receipt_name, fn($query, $term) => $query->where('receipt_name', 'like', "%{$term}%"));
    //         session()->flash('message', 'get table query111'.  $this->tableQuery->toRawSql());
    
    //     }
    //     dd( $this->tableQuery->toRawSql());
    //     return  $this->tableQuery;
    }


    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            
            ->columns([
                Tables\Columns\TextColumn::make('express')
                ->label(__("transfer.in.express"))
                //->searchable(isIndividual: true)
                ,
                // Tables\Columns\TextColumn::make('transfer_type')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                ->label(__("transfer.in.amount"))
                    
                    ,
                Tables\Columns\TextColumn::make('currency.name')
                ->label(__("transfer.in.currency"))
                    //->sortable()
                    ,
                Tables\Columns\TextColumn::make('account.name')
                ->label(__("transfer.in.account"))
                    ,
                Tables\Columns\TextColumn::make('com')
                     ->label(__("transfer.in.com"))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ,
                Tables\Columns\TextColumn::make('com_currency.name')
                ->toggleable(isToggledHiddenByDefault: true)
                 ->label(__("transfer.in.comCurrency"))
                    ,
                Tables\Columns\TextColumn::make('entity.name')
                 ->label(__("transfer.in.entity"))
                    
                    ->toggleable(isToggledHiddenByDefault: true)
                    //->sortable()
                    ,
                Tables\Columns\TextColumn::make('user.name')
                 ->label(__("transfer.in.user"))
                ->toggleable(isToggledHiddenByDefault: true),
                    
                // Tables\Columns\TextColumn::make('transaction_id')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('purpose.name')
                ->label(__("transfer.in.purpose"))
                ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('sender_name')
                ->label(__("transfer.in.senderName"))
                ->toggleable(isToggledHiddenByDefault: true)
                    //->searchable()
                    ,
                Tables\Columns\TextColumn::make('sender_mobile')
                ->label(__("transfer.in.senderMobile"))
                ->toggleable(isToggledHiddenByDefault: true)
                ,
                Tables\Columns\TextColumn::make('receipt_name')
                ->label(__("transfer.in.receiptName"))
                //->searchable(isIndividual: true)
                ,
                Tables\Columns\TextColumn::make('receipt_mobile')
                ->label(__("transfer.in.receiptMobile"))
                  //  ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('note')
                ->label(__("transfer.in.note"))
                    ,
                Tables\Columns\TextColumn::make('transfer_date')
                ->label(__("transfer.in.transferDate"))
                    ->date()
                    //->sortable()
                    ,
                Tables\Columns\TextColumn::make('state')
                ->label(__("transfer.in.state"))
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('payTransfer')
                ->label(__('transfer.out.payTransfer'))
                ->action(function (array $data,$record): void {
               // dd($record);
                $data +=[
                    'in_transfer_id' => $record->id,
                    'amount' => $record->amount,
                    'currency_id' => $record->currency->id,
                ];

             //  dd($data);
              $payment= PayTransfer::create($data);
              $payment->InTransfer->state->transitionTo(Paid::class);
                Notification::make()
                ->title(__('Saved successfully'))
                ->success()
                ->send();
               // $this->
            })
                 ->form(function($record){return PayTransferForm::get($record->id,$this->isExport);})
                            ,
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([

                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\Action::make("pay mutiple")
                    ->label(__('transfer.out.PayMultipe'))
                    //
                ]),
            ]);
    }


    public function render()
    {
        return view('livewire.search-result-table');
    }

}
