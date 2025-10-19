<?php
namespace App\Forms;

// use App\Models\InTransfer;
// use App\Models\PayTransfer;
use Illuminate\Support\Facades\Auth;
use Filament\Forms;
use App\Livewire\TransferInfoList;
use App\Models\Accounts\Account;
use App\Models\InTransfer;
use Filament\Forms\Get;
class PayTransferForm
{
    public static function get($transferId, $export): array
    {
        return [
            Forms\Components\Livewire::make(TransferInfoList::class, ['transferId' =>$transferId]),
            Forms\Components\Fieldset::make(__("transfer.out.payDetail"))
            ->schema([
                Forms\Components\Grid::make(__("transfer.out.account"))
                ->schema([
                    Forms\Components\Select::make('payment_type')
                    ->options(function()use($export){
                        if (! $export)
                           return [
                            1 =>__('transfer.out.cash'),
                            2 =>__('transfer.out.toAccount')];
                            return [3 => __('transfer.out.export')];
                    })
               //     ->disabledOn('edit')
                    ->live(onBlur: true)
                    ->label(__("transfer.out.paymentType"))
                    ->required()
                    ->disablePlaceholderSelection()
                   ->default($export?3:1)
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

                    ->default(function($record)use($transferId){
                        $transfer=InTransfer::withoutGlobalScope("App\Models\Scopes\EntityScope")->where("id",$transferId)->first();
                            // dd($transfer);
                     //      dd(Auth::user()->entity,Auth::user());
                            $comm=Auth::user()->entity->get_commission($transfer->amount,$transfer->currency_id,2);
                          //  dd('dddddddddddd');
                          return $comm;

                         //   $set('com',$comm);
                    }),
                    Forms\Components\Select::make('com_currency_id')
                    ->relationship('comCurrency', 'name')
                    ->default(fn() => Auth::user()->entity->currency_id)
                    ->label(__("transfer.out.comCurrency")),
                ])
                ->columns(1)
                ->columnSpan(1)
                ,
                Forms\Components\Grid::make(__("transfer.out.express"))
                ->schema([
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

        ];
    }
}
