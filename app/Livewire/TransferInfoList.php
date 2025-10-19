<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists; 
use App\Models\InTransfer;

use Filament\Infolists\Infolist;
        use Filament\Infolists\Components\TextEntry;
        use Filament\Infolists\Components\Section;
        use Filament\Infolists\Components\Grid;
        use Filament\Support\Enums\FontWeight;
        use Filament\Support\Enums\IconPosition;

class TransferInfoList extends Component implements HasInfolists
{
    use InteractsWithInfolists;

    public $transferId;
    protected $transfer;



    public function mount($transferId): void
    {    
        // $query=InTransfer::where("id",$transferId);


        $this->transfer =InTransfer::withoutGlobalScope("App\Models\Scopes\EntityScope")->where("id",$transferId)->first() ;

        //dd($query->toSql(),$transferId); 


 
    }


    public function productInfolist(): Infolist
{

  //  dd( $this->transfer);
    return Infolist::make($this)
       
        ->record( $this->transfer)
     //  ->disableState()
    // ->statePath('transfer'.$this->transfer->express)
        ->schema([
       
            Section::make()
            ->schema([

                Grid::make()
                      ->schema([
                        TextEntry::make('amount')
                        ->weight(FontWeight::Bold)
                       // ->color('warning')
                        ->label(__('transfer.in.amount'))
                        ->numeric(locale: 'en'),

                        TextEntry::make('currency.currency_code')
                        ->color('danger')
                        ->label(__('transfer.in.currency'))
                        ->weight(FontWeight::Bold),  
                    ])->columnSpan(1)
                    ->columns(1)
                    ,

                Grid::make()
                ->schema([
                    TextEntry::make('receipt_name')
                    ->icon('heroicon-c-user-minus')
                   // ->iconPosition(IconPosition::Before)
                    ->iconColor('success')
                    
                    ->label(__('transfer.in.receiptName')),
                    TextEntry::make('receipt_mobile')
                    ->icon('heroicon-m-phone-arrow-down-left')
                    ->iconColor('success')
                    ->label(__('transfer.in.receiptMobile')),
                    ])->columnSpan(1)
                    ->columns(1),
                    Grid::make()
                      ->schema([
                    TextEntry::make('sender_name')
                    ->icon('heroicon-c-user-plus')
                    ->iconPosition(IconPosition::Before)
                    ->iconColor('primary')
                    ->label(__('transfer.in.senderName')),
                    TextEntry::make('sender_mobile')
                    ->icon('heroicon-m-phone-arrow-up-right')
                    ->iconColor('primary')
                    ->label(__('transfer.in.senderMobile')),
                    ])->columnSpan(1)
                    ->columns(1),
                    Grid::make()
                      ->schema([
                       // TextEntry::make('express'),
                       TextEntry::make('express')
                        ->label(__('transfer.in.express'))
                        ->copyable()
                        ->copyMessage(__('transfer.out.copyed'))
                        ->copyMessageDuration(1500)
                        ->weight(FontWeight::Bold),
                        TextEntry::make('note')
                        ->icon('heroicon-m-information-circle')
                        ->iconColor('info')
                        ->label(__('transfer.in.note'))
                        ->lineClamp(3),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                ])->columns(3),
                      ]);
}

    public function render()
    {
        return view('livewire.transfer-info-list');
    }
}
