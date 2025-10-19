<?php

namespace App\Traits;

trait HasPayTransferForm
{
    //
    public function payTransferForm(Form $form): Form
    {
        return $form
        ->schema(
            [                    
                Forms\Components\Livewire::make(TransferInfoList::class, fn($record)=>['transferId' =>$record->id])
                ,
                Forms\Components\Fieldset::make(__("transfer.out.payDetail"))
                ->schema([
                    Forms\Components\Grid::make(__("transfer.out.account"))
                    ->schema([
                        Forms\Components\Select::make('payment_type')
                        ->options(function(){
                            if (!$this->isExport)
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
                       ->default(fn()=>$this->isExport?3:1)
                        ->live(),
                        Forms\Components\Select::make('account_id')
                        ->required()
                        ->label(__("transfer.out.account"))
                        ->relationship('account', 'name',
                        function($query,$get){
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
                  //  Forms\Components\Hidden::make('in_transfer_id'),
                    Forms\Components\DatePicker::make('payment_date')
                    ->default(date(now()))
                    //->locale('ar')
                    ->disabledOn('edit')
                    ->label(__("transfer.out.paymentDate"))
                ->required(),
                Forms\Components\TextInput::make('note')
                ->label(__("transfer.out.note"))
                ,
                    ])
                    ->columns(1)
                    ->columnSpan(2),
                ])
                ->columns(4),

                ]);

    }
}
