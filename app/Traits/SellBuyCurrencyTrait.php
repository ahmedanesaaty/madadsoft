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
use App\Models\Accounts\ExchangeRate;
use App\Models\CurrencyExchangeRate;

use Filament\Forms\Get;
use Filament\Tables\Filters\Filter;
// use Illuminate\Database\Eloquent\Builder;
use App\Helpers\Accounting;
use Filament\Tables\Actions\ActionGroup;
use App\Models\States\Approved;
use App\Models\States\Paid;
use App\Models\SellCurrency;
trait SellBuyCurrencyTrait
{

//      public static function getGloballySearchableAttributes(): array
//   {
//       return ['express','receipt_name', 'receipt_mobile'];
//   }
  
//   public static function getGlobalSearchResultDetails( $record): array
//   {
//       return [
//           'amount' => $record->amount,
//           'currency'=>$record->currency->name,
//           'express' => $record->express,
//           //'receipt_name' => $record->receipt_name
  
//       ];
//   }
  
    public static function form(Form $form): Form
    {

        //dd(Auth::user()->entity->currency_id);
        return $form
            ->schema([

                Forms\Components\Fieldset::make(fn()=> self::$isSelling ?__("currency.operation.selling"):__("currency.operation.buying"))
                ->schema([
                    Forms\Components\Grid::make()
                    ->schema([
                        Forms\Components\Grid::make()
                        ->schema([
                            Forms\Components\TextInput::make('amount')
                          
                            ->label(__("currency.sell.amount"))
                           ->live(onBlur: true)
                         //   ->live(debounce: 500)
                         //  ->reactive()
                            ->afterStateUpdated(function ($set,$get) {
                            
                                // $exchangeRate=ExchangeRate::where('currency_id',$state)->latest()->first();
                                if($get('exchange_rate') && $get('amount'))
                                $set('cost_amount', $get('exchange_rate') * $get('amount'));
                               else
                               $set('cost_amount',0);
                             })
                             ->required()
                            ->default(0.00),
                            Forms\Components\Select::make('currency_id')
                            ->relationship('currency', 'name',  function($query){$query->has('exchangeRates')->has('currencyExchangeRates')->whereNot('id',Auth::user()->entity->currency_id);//dd($query->toSql());
                                return $query;})
                            ->default(fn() => Auth::user()->entity->currency_id)
                            ->label(__("currency.sell.currency"))
                            ->live()
                            ->afterStateUpdated(function ($set,?string $state,$get) {
                                if(!$state)
                                return;
                                 $exchangeRate=CurrencyExchangeRate::where(['currency_id' => $state,'to_currency_id'=>Auth::user()->entity->currency_id])->latest()->first();
                                 if($exchangeRate)
                                 {
                                    if( self::$isSelling)
                                 $val=$exchangeRate->selling !=0?$exchangeRate->selling : 0;
                                else
                                $val=$exchangeRate->buying !=0?$exchangeRate->buying : 0;

                                 $set('exchange_rate',$val);
                                 if($get('amount'))
                                 $set('cost_amount', $get('exchange_rate') * $get('amount'));

                                 }
                                 
                             })
                            ,
                            
                           
                        ])
                        ->columns(1)
                        ->columnSpan(1),

                      

                        Forms\Components\Grid::make(__("transfer.in.account"))
                        ->schema([
                            Forms\Components\TextInput::make('exchange_rate')
                            ->required()
                            ->disabled(fn($get)=>!$get('amount')) 
                         //   ->disabled(fn($get)=>==null)

                            ->label(fn()=> self::$isSelling ?__("currency.sell.exchangeRate"):__("currency.buy.exchangeRate"))
                            ->afterStateUpdated(function ($set, $get) {
                                // if(!$state)
                                // return;
                                // $exchangeRate=ExchangeRate::where('currency_id',$state)->latest()->first();
                               
                                if($get('exchange_rate') && $get('amount'))
                                 $set('cost_amount', $get('exchange_rate') * $get('amount'));
                                else
                                $set('cost_amount',0);
                             })
                             ->live(debounce: 500)
                            // ->reactive()
                           //  ->live()
                            ,           
                        Forms\Components\TextInput::make('cost_amount')
                        ->required()
                        ->readOnly()
                        ->label(__("currency.sell.costAmount"))
                        ])
                        ->columns(1)
                        ->columnSpan(1),
                        Forms\Components\Grid::make(4)
                        ->schema([

                            Forms\Components\Select::make('account_type')
                            ->options(fn()=>[1 =>__('currency.sell.cash'),2 =>__('currency.sell.fromAccount')])
                    
                            ->live(onBlur: true)
                            ->label(__("currency.sell.accountType"))
                            ->required()
                            ->disablePlaceholderSelection()
                            ->default(1)
                            ->afterStateUpdated(function ($set) {
                                // if(!$state)
                                // return;
                                // $exchangeRate=ExchangeRate::where('currency_id',$state)->latest()->first();
                               
                                 $set('account', null);
                             })
                            ,
                            Forms\Components\Select::make('account_id')
                            ->required()
                            ->label(__("currency.sell.account"))
                            ->relationship('account', 'name',
                            function(Builder $query,Get $get){

                                $helper=new Accounting();

                               
                                if($get('account_type') == 1)
                                return $query->where('category_id',$helper->cashAccountCat());
                                if($get('account_type') == 2)
                                return $query->where('category_id',$helper->customerAccountCat());
                            })
                            ->searchable()
                            ->preload(),
                        ])
                        ->columns(1)
                        ->columnSpan(1),



                        Forms\Components\Grid::make(__("transfer.in.express"))
                                ->schema([

                                    Forms\Components\DatePicker::make('operation_date')
                                    ->default(date(now()))
                                    ->locale('ar')
                                    ->disabledOn('edit')
                                    ->label(__("currency.sell.operationDate"))
                                ->required(),
                                // Forms\Components\TextInput::make('money_resource')
                                // //->required()
                                // ->label(__("currency.sell.moneyResource")),
                                Forms\Components\TextInput::make('docId')
                                ->label(__("transfer.in.doc"))
                               // ->readOnly()
                                ->disabled()
                                ->maxLength(15),

                                ])
                               ->columns(1)
                                ->columnSpan(1),


    
                              
                                ])
                                ->columns(4),


                                Forms\Components\Grid::make(3)
                                ->schema([
                
                                    
                
                                            Forms\Components\Grid::make(__("transfer.in.receipt"))
                                            ->schema([
                                                Forms\Components\TextInput::make('customer_name')
                                              //  ->required()
                                                ->label(__("currency.sell.customerName"))
                                                ->maxLength(191),
                                            Forms\Components\TextInput::make('customer_mobile')
                                            ->label(__("currency.sell.customerMobile"))
                                             //   ->required()
                                                ->maxLength(191),
                
                                            ])->columnSpan(1),
                                            Forms\Components\Grid::make(__("transfer.in.sender"))
                                            ->schema([
                                                Forms\Components\Select::make('identity_type_id')
                
                                            ->relationship('identity_type','name')
                                            ->label(__("currency.sell.identityType"))
                                        //  ->required()
                                            ->disablePlaceholderSelection()
                                            ,
                
                                            Forms\Components\TextInput::make('identity_id')
                                            ->label(__("currency.sell.identityId"))
                                             //   ->required()
                                                ->maxLength(191),
                
                
                                            ])->columnSpan(1),
                
                
                                    Forms\Components\Grid::make()
                                    ->schema([
                                    Forms\Components\Select::make('sell_purpose_id')
                                    ->relationship('sell_purpose', 'name')
                                    ->label(__("currency.sell.purpose"))
                                    //->disablePlaceholderSelection()
                                    //->required()
                                    ,
                                Forms\Components\TextInput::make('note')
                               // ->required()
                                    ->label(__("transfer.in.note"))
                                   // ->rows(2)
                                    ,
                               
                                    ])
                                    ->columns(1)
                                    ->columnSpan(1),
                                    
                                
                                ]),
        
                            ]),
                        ]);
            //          Forms\Components\FieldSet::make( __("currency.sell.otherInfo"))
            //          ->schema([

                                   
             

            // ]);
    }

    public static function table(Table $table): Table
    {
        //dd(SellCurrency::query()->toSql(),Auth::user());
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entity.name')
                ->label(__("currency.sell.entity"))
                                ->sortable(),
                            Tables\Columns\TextColumn::make('account.name')
                            ->label(__("currency.sell.account"))
                                ->sortable(),
                            Tables\Columns\TextColumn::make('currency.name')
                            ->label(__("currency.sell.currency"))
                                
                                ->sortable(),
                            // Tables\Columns\TextColumn::make('operation_type')
                            // ->label(__("currency.sell.operationType"))
                                
                            //     ->sortable(),
                            Tables\Columns\TextColumn::make('amount')
                            ->label(__("currency.sell.amount"))
                                ->numeric()
                                ->sortable(),
                            Tables\Columns\TextColumn::make('cost_amount')
                            ->label(__("currency.sell.costAmount"))
                                ->numeric()
                                ->sortable(),
                            Tables\Columns\TextColumn::make('exchange_rate')
                            ->label(fn()=> self::$isSelling ?__("currency.sell.exchangeRate"):__("currency.buy.exchangeRate"))
                                ->numeric()
                                ->toggleable(isToggledHiddenByDefault: true)
                                ->sortable(),
                            Tables\Columns\TextColumn::make('cost_currency.name')
                            ->label(__("currency.sell.costCurrency"))
                            ->toggleable(isToggledHiddenByDefault: true)
                                ->sortable(),
                              
                                Tables\Columns\TextColumn::make('doc_id')
                                ->label(__("transfer.in.doc")) 
                                ->toggleable(isToggledHiddenByDefault: true),
                            Tables\Columns\TextColumn::make('user.name')
                            ->label(__("currency.sell.user"))
                            ->toggleable(isToggledHiddenByDefault: true)
                                ->sortable(),
                            // Tables\Columns\TextColumn::make('transaction.id')
                            //     ->numeric()
                            //     ->sortable(),
                            Tables\Columns\TextColumn::make('customer_name')
                            ->toggleable(isToggledHiddenByDefault: true)
                            ->label(__("currency.sell.customerName"))
                                ->searchable(),
                            Tables\Columns\TextColumn::make('customer_mobile')
                            ->toggleable(isToggledHiddenByDefault: true)
                            ->label(__("currency.sell.customerMobile"))
                                ->searchable(),
                            // Tables\Columns\TextColumn::make('identity_type')
                            //     ->searchable(),
                            // Tables\Columns\TextColumn::make('identity_id')
                            //     ->searchable(),
                            // Tables\Columns\TextColumn::make('sell_purpose')
                            //     ->searchable(),
                            // Tables\Columns\TextColumn::make('note')
                            //     ->searchable(),
                            Tables\Columns\TextColumn::make('operation_date')
                            ->label(__("currency.sell.operationDate"))
                                ->date()
                                ->sortable(),
                            // Tables\Columns\TextColumn::make('doc_status')
                            //     ->numeric()
                            //     ->sortable(),
                            Tables\Columns\TextColumn::make('created_at')
                                ->dateTime()
                                ->sortable()
                                ->toggleable(isToggledHiddenByDefault: true),
                            Tables\Columns\TextColumn::make('updated_at')
                                ->dateTime()
                                ->sortable()
                                ->toggleable(isToggledHiddenByDefault: true),            ])
            // ->filters([
            // ])
            ->defaultSort('created_at','desc')

            ->actions([
                ActionGroup::make([
                Tables\Actions\Action::make('confirm')
                ->color("warning")
                ->label(__('transfer.confrim'))
                ->visible(fn ($record) => $record->doc_status==0)
                ->authorize('confirm')
                // ->authorize(fn ($record) => auth()->user()->can(self::$postPolicy, $record))
               ->action(function($record){
              //  $record->state->transitionTo(Approved::class);
                 $helper=new Accounting();
                 $helper->SellBuyJournal($record->id); 
                // $record->doc_status=1;
                // $record->save();
                 
               }),
                Tables\Actions\ViewAction::make(),
              
                Tables\Actions\EditAction::make()->visible(fn ($record) => $record->doc_status==0)
               
            ]),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }


    public static function getPermissionPrefixes(): array
    {
        return [
            'view_any',
            'view',
            'show_other',
            'create',
            'update',
            'update_other',
           
           // 'restore_any',
           // 'replicate',
        //    'reorder',
            'delete',
            'delete_other',
      
            // 'restore',
          // 'force_delete_any',
            'confirm',
             'confirm_other'
        ];
    }

}
