<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;

use Filament\Forms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Auth;
use App\Models\Accounts\Account;
use Filament\Forms\Get;

class PayTransferForm extends Component implements HasForms
{
    use InteractsWithForms;
    public $transferId;
    public $transfer;

    public function mount($transferId = null): void
    {
        parent::mount();

   
        $this->transfer = InTransfer::find($transferId)->first();

        // Store the custom parameter
        $this->transferId = $transferId;

        // Use the parameter in your form initialization logic if needed
        if ($this->transfer) {
            $this->form->fill([
                'in_transfer_id' => $this->transferId,
            ]);
        }
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                
                Forms\Components\Grid::make(__("transfer.out.account"))
                ->schema([

                    Forms\Components\Grid::make(__("transfer.out.account"))
                    ->schema([
                        Forms\Components\Select::make('payment_type')
                        ->options(function(){
                            if (!self::$isExport)
                               return [
                                1 =>__('transfer.out.cash'),
                                2 =>__('transfer.out.fromAccount')];
                                return [3 => __('transfer.out.export')];
                        })
                   //     ->disabledOn('edit')
                        ->live(onBlur: true)
                        ->label(__("transfer.out.paymentType"))
                        ->required()
                        ->disablePlaceholderSelection()
                       ->default(fn()=>self::$isExport?3:1)
                        ->live(),
                        Forms\Components\Select::make('account_id')
                        ->required()
                        ->label(__("transfer.out.account"))
                        ->relationship('account', 'name',
                        function(Builder $query,Get $get){
                            if($get('payment_type') == 1)
                            return $query->where('account_type',Account::BANK);
                            if($get('payment_type') == 2)
                            return $query->where('account_type',Account::RECEIVABLE);
                            if($get('payment_type') == 3)
                            return $query->where('account_type',Account::CURRENT_LIABILITY);

                        } )
                        ->searchable()
                        ->preload()
                       // ->disabledOn('edit'),
                    ])
                    ->columns(1)
                    ->columnSpan(1),


                    Forms\Components\Grid::make(__("transfer.out.amount"))
                    ->schema([
                        Forms\Components\TextInput::make('amount')
                        ->required()
                        ->label(__("transfer.out.amount"))
                        ->default(0.00),
    
                        Forms\Components\Select::make('currency_id')
                        ->relationship('currency', 'name')
                        ->default(fn() => Auth::user()->entity->currency_id)
                        ->label(__("transfer.out.currency")),
                    ])
                    ->label(__("transfer.out.amount"))
                  ->columnSpan(1)
                   ->columns(1)
                    ,
                    Forms\Components\Grid::make(__("transfer.in.com"))
                    ->schema([
                        Forms\Components\TextInput::make('com')
                        ->required()
                        ->label(__("transfer.out.com"))
                        ->default(0),
                        Forms\Components\Select::make('com_currency_id')
                        ->relationship('com_currency', 'name')
                        ->default(fn() => Auth::user()->entity->currency_id)
                        ->label(__("transfer.out.comCurrency")),
                    ])
                    ->columns(1)
                    ->columnSpan(1)
                    ,
                    Forms\Components\Grid::make(__("transfer.out.express"))
                    ->schema([
                      
                      
                  //  ->visibleOn('view')
                  Forms\Components\TextInput::make('in_transfer_id')
                  ->readOnly()

                    ->label(__("transfer.out.transfer"))
                    ->maxLength(191),
                    Forms\Components\DatePicker::make('payment_date')
                    ->default(date(now()))
                    ->locale('ar')
                    ->disabledOn('edit')
                    ->label(__("transfer.out.paymentDate"))
                ->required(),

                    ])
                   // ->columns(2)
                    ->columnSpan(1)


                ])
                ->columns(4),

                // Forms\Components\Grid::make(6)
                // ->schema([

                   
                //     ,
                // ]),
                Forms\Components\Grid::make(3)
                ->schema([
                    Forms\Components\Section::make(__("transfer.out.otherInfo"))
                    ->schema([
                Forms\Components\TextInput::make('note')
                ->required()
                    
                    ->label(__("transfer.out.note"))
                   // ->rows(2)
                    ,
               
                    ])
                    ->columnSpan(1),

                ]),

            ]);
        }
 
        public static function infolist(Infolist $infolist): Infolist
        {
            return $infolist
            ->columns(3)
            ->record($this->transfer)
            // ->items([
            //     'amount' => $this->transfer->amount,
            //     'express' => $this->transfer->express,
            //     'currency' => $this->transfer->currency->name,
            //     'receipt_name' => $this->transfer->receipt_name,
            //     'receipt_mobile' => $this->transfer->receipt_name,
            //     'sender_name' => $this->transfer->sender_name,
            //     'sender_mobile' => $this->transfer->sender_mobile,
            //     'created_at' => $this->transfer->created_at->format('M d, Y'),
            //  ]),
            ->schema([
                TextEntry::make('express'),
                TextEntry::make('amount'),
                TextEntry::make('currency.name'),
                TextEntry::make('receipt_name'),
                TextEntry::make('receipt_mobile'),
                TextEntry::make('sender_name'),
                TextEntry::make('sender_mobile'),
             //   TextEntry::make('express'),
                // ...
            ]);
        }
    public function render()
    {
        return view('livewire.pay-transfer-form');
    }
}
