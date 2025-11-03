<?php

namespace App\Traits;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use App\Models\Accounts\Account;
use App\Models\InTransfer;
use Filament\Forms\Get;
use Filament\Tables\Filters\Filter;
use App\Livewire\TransferInfoList;
use App\Helpers\Accounting;
use Filament\Tables\Actions\ActionGroup;
trait OutgoingTransfer
{
    //
    

    // protected function getForm(InTransfer $record):form
    // {
    //     dd($record);

    // }
    public static function form(Form $form): Form
    {
       // dd(request()->route('record'));

     //  fn ($record) =>dd($record);
        // return $form
        // ->schema( PayTransferForm::get(request()->route()->parameter('record'),self::$isExport));
        return $form
            ->schema([

                Forms\Components\Livewire::make(TransferInfoList::class, fn($record)=>['transferId' =>$record->in_transfer_id])
                ->columnSpanFull(),
                Forms\Components\Fieldset::make(__("transfer.out.payDetail"))
                ->schema([
                    Forms\Components\Grid::make(__("transfer.out.account"))
                    ->schema([
                        Forms\Components\Select::make('payment_type')
                        ->options(function(){
                            if (! self::$isExport)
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
                       ->default(self::$isExport?3:1)
                        ,
                        Forms\Components\Select::make('account_id')
                        ->required()
                        ->label(__("transfer.out.account"))
                        ->relationship('account', 'name',
                        function($query,$get){
                            $helper=new Accounting();

                            if($get('payment_type') == 1)
                            return $query->where('category_id',$helper->cashAccountCat());
                            if($get('payment_type') == 2)
                            return $query->where('category_id',$helper->customerAccountCat());
                            if($get('payment_type') == 3)
                            return $query->where('category_id',$helper->targetAccountCat());
    
                        } )
                        ->searchable()
                        ->preload()
                        // ->live(onBlur: true)
                        // ->afterStateUpdated(function ($set,$record) {
                           

                        //     // $transfer=InTransfer::where("id",$record->in_transfer_id)->first();
                        //     // dd($transfer);
                        //     $comm=Auth::user()->entity->get_commission(20000,2);
                        //     dd('dddddddddddd');
                         
                        //     $set('com',$comm);
                           

                        // })
                       // ->disabledOn('edit'),
                    ])
                    ->columns(1)
                    ->columnSpan(1),
    
                   Forms\Components\Grid::make(__("transfer.in.com"))
                    ->schema([
                        Forms\Components\TextInput::make('com')
                        ->required()
                        ->label(__("transfer.out.com"))
                      
                        // ->default(function($record){
                        //     $transfer=InTransfer::where("id",$record->in_transfer_id)->first();
                        //     dd($transfer);
                        //     $comm=Auth::user()->entity->get_commission($transfer->amount,2);
                        //     return $comm;
                        // })
                        ,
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
            ])
        ;
        }    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('InTransfer.express')
                ->label(__("transfer.in.express"))
               
                ,
                // Tables\Columns\TextColumn::make('transfer_type')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('InTransfer.amount')
                ->label(__("transfer.in.amount"))
                    
                    ,
                Tables\Columns\TextColumn::make('InTransfer.currency.currency_code')
                ->label(__("transfer.in.currency"))
                    ->sortable(),
                Tables\Columns\TextColumn::make('account.name')
                ->label(__("transfer.in.account"))
                    ,
              
                
                Tables\Columns\TextColumn::make('doc_id')
                ->label(__("transfer.in.doc")) 
                ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('com')
                     ->label(__("transfer.out.com"))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ,
                Tables\Columns\TextColumn::make('com_currency.name')
                ->toggleable(isToggledHiddenByDefault: true)
                 ->label(__("transfer.in.comCurrency"))
                    ,
                Tables\Columns\TextColumn::make('entity.name')
                 ->label(__("transfer.in.entity"))
                    
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                 ->label(__("transfer.in.user"))
                ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('note')
                ->label(__("transfer.out.note"))
                    ,
                Tables\Columns\TextColumn::make('payment_date')
                ->label(__("transfer.out.paymentDate"))
                    ->date()
                    ->sortable(),
                    Tables\Columns\IconColumn::make('doc_status')
                    ->label(__("transfer.out.submitted"))

                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label(__("transfer.in.created"))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
            
            ])
            ->defaultSort('created_at','desc')
            ->actions([
                ActionGroup::make([
                Tables\Actions\Action::make('confirm')
                ->label(__('transfer.confrim'))
                ->color("warning")
                ->visible(fn ($record) => $record->doc_status==0)
                ->authorize(fn ($record) => auth()->user()->can(self::$postPolicy, $record))
               ->action(function($record){
            //    $record->state->transitionTo(Approved::class);
                     $helper=new Accounting();
                      $helper->OutTransferJournal($record->id); 
                //          $record->doc_status=1;
                // $record->save();
                 
               }),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->visible(fn ($record) => $record->doc_status==0)
            ]),
               
            ]);
            // ->bulkActions([
            //     Tables\Actions\BulkActionGroup::make([
            //         Tables\Actions\DeleteBulkAction::make(),
            //     ]),
            // ]);
    }


    
    public static function getPermissionPrefixes(): array
    {
        return [
           'view_any',
            'view',
            'show_other' ,
            'create',
            'update',
            'update_other',
           
           // 'restore_any',
           // 'replicate',
        //    'reorder',
       
            'delete',
            'delete_other',
    //    'search',
          //  'restore',
          // 'force_delete_any',
            'confirm',
             'confirm_other'
        ];
    }
}
