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
use App\Models\Accounts\Entity;
use App\Models\ReceiptTransfer;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Get;
use Filament\Tables\Filters\Filter;

use App\Models\States\Approved;
use App\Models\States\Paid;
use App\Helpers\Accounting;


trait IncomingTransfer
{

   public static function getGloballySearchableAttributes(): array
   {
      return ['express','receipt_name', 'receipt_mobile'];
   }
  
  public static function getGlobalSearchResultDetails( $record): array
  {
      return [
          'amount' => $record->amount,
          'currency'=>$record->currency->name,
          'express' => $record->express,
          //'receipt_name' => $record->receipt_name
  
      ];
  }
  
    public static function form(Form $form): Form
    {



        
        return $form
            ->schema([
                Forms\Components\Grid::make(__("transfer.in.account"))
                ->schema([

                    Forms\Components\Grid::make(__("transfer.in.account"))
                    ->schema([
                        Forms\Components\Select::make('transfer_type')
                        ->options(function(){
                            if (self::$isReceipt)
                               return [
                                1 =>__('transfer.in.cash'),
                                2 =>__('transfer.in.fromAccount')];
                                return [3 => __('transfer.in.import')];
                        })
                   //     ->disabledOn('edit')
                        ->live(onBlur: true)
                        ->label(__("transfer.in.transferType"))
                        ->required()
                        ->disablePlaceholderSelection()
                       ->default(fn()=>self::$isReceipt?1:3)
                       ->disabled(!self::$isReceipt)
                        ,
                        Forms\Components\Select::make('account_id')
                        ->required()
                        ->label(__("transfer.in.account"))
                        ->relationship('account', 'name',
                        function(Builder $query,$get){
                            $helper=new Accounting();
                            
                            if(self::$isReceipt)
                            {
                                if($get('transfer_type')==1)
                               
                                return $query->where('category_id',$helper->cashAccountCat());
                                return $query->where('category_id',$helper->customerAccountCat());


                            }
                            return $query->where('category_id',$helper->targetAccountCat());
                        } )
                        ->searchable()
                        ->preload(),
                      
                       // ->disabledOn('edit'),
                    ])
                    ->columns(1)
                    ->columnSpan(1),
                    Forms\Components\Grid::make(__("transfer.in.amount"))
                    ->schema([
                        Forms\Components\TextInput::make('amount')
                        ->required()
                        ->numeric()
                        ->label(__("transfer.in.amount"))
                        ->minValue(3000)
                  
                        ,
    
                        Forms\Components\Select::make('currency_id')
                       // ->relationship('currency', 'name')
                        ->relationship('currency', 'name', fn($query)=> $query->has('exchangeRates'))
                        ->default(fn() => Auth::user()->entity->currency_id)
                        ->label(__("transfer.in.currency")),
                    ])
                    ->label(__("transfer.in.amount"))
                  ->columnSpan(1)
                   ->columns(1)
                    ,
                    Forms\Components\Grid::make(__("transfer.in.com"))
                    ->schema([
                        Forms\Components\TextInput::make('com')
                              ->label(__("transfer.in.com"))
                        ->prefixAction(function () {
                            return Forms\Components\Actions\Action::make('generate')
                                ->label(__("commission.action.calc"))
                                ->icon('heroicon-m-calculator')
                              //  ->visible(fn($get)=>$get('imp_commission_table')==null)
                              //  ->requiresConfirmation()
                                ->color('primary')
                                ->action(function ($set,$get) {
                                    if($get('amount') && $get('currency_id'))
                                    {
                                        $comm=Auth::user()->entity->get_commission($get('amount'),$get('currency_id'));
                                        $set('com',$comm);
                                    }
                                    
                                });
                        })
                        //->default(0)
                        ,
                        Forms\Components\Select::make('com_currency_id')
                       // ->relationship('comCurrency', 'name')
                        ->relationship('comCurrency', 'name', fn($query)=> $query->has('exchangeRates'))
                        ->default(fn() => Auth::user()->entity->currency_id)
                        ->label(__("transfer.in.comCurrency")),
                    ])
                    ->columns(1)
                    ->columnSpan(1)
                    ,
                    Forms\Components\Grid::make(__("transfer.in.express"))
                    ->schema([
                        Forms\Components\Select::make('target_id')
                        ->relationship('target', 'name')
                        ->required()
                       
                        ->label(__("transfer.in.target")),
                     
                        Forms\Components\DatePicker::make('transfer_date')
                        ->default(date(now()))
                        ->locale('ar')
                        ->disabledOn('edit')
                        ->label(__("transfer.in.transferDate"))
                    ->required(),
                    ])
                    ->columns(1)
                    ->columnSpan(1),


                    Forms\Components\Grid::make(__("transfer.in.express"))
                    ->schema([
                        Forms\Components\TextInput::make('express')
                        ->label(__("transfer.in.express"))
                        ->disabled()
                        ->maxLength(15),
                        Forms\Components\TextInput::make('docId')
                        ->label(__("transfer.in.doc"))
                       // ->readOnly()
                        ->disabled()
                        ->maxLength(15),
                       
                      
                  
                    
                   
                    ])
                    ->columns(1)
                    ->columnSpan(1),

       
                     ])
                ->columns(5),

            
                Forms\Components\Grid::make(3)
                ->schema([
                      Forms\Components\Section::make(__("transfer.in.receipt"))
                    ->schema([
                        Forms\Components\TextInput::make('receipt_name')
                        ->required()
                        ->regex('/^(\b[\p{L}\p{N}]+\b[\s\r\n]*){3,}$/u')
                        ->validationMessages([
                            'regex' => ':attribute يجب ان لا يقل عن ثلاثة اسماء.',
                        ])
                        // ->rules(['min_words:3'])
                        // ->placeholder('Enter at least 3 words')
                        ->label(__("transfer.in.receiptName"))
                        ->maxLength(191),
                    Forms\Components\TextInput::make('receipt_mobile')
                    ->label(__("transfer.in.receiptMobile"))
                        ->required()
                        ->maxLength(191),
                    ])->columnSpan(1),
                    Forms\Components\Section::make(__("transfer.in.sender"))
                    ->schema([
                        Forms\Components\TextInput::make('sender_name')
                        ->required()
                        ->regex('/^(\b[\p{L}\p{N}]+\b[\s\r\n]*){3,}$/u')
                        ->validationMessages([
                            'regex' => ':attribute يجب ان لا يقل عن ثلاثة اسماء',
                        ])
                        // ->rules(['min_words:3'])
                        // ->placeholder('Enter at least 3 words')
                        ->label(__("transfer.in.senderName"))
                        ->maxLength(191)
                        ,
                    Forms\Components\TextInput::make('sender_mobile')
                    ->label(__("transfer.in.senderMobile"))
                        ->required()

                        ->maxLength(191),


                    ])->columnSpan(1),


                    Forms\Components\Grid::make(__("transfer.in.otherInfo"))
                    ->schema([
                        Forms\Components\TextInput::make('ref_doc')    
                        ->label(__("transfer.in.refDoc"))
                        ->maxLength(191),
                        Forms\Components\Select::make('purpose_id')

                        ->relationship('purpose','name')
                        ->label(__("transfer.in.purpose"))
                       ->required()
                       ->default(1)
                        ->disablePlaceholderSelection()
                        ,
                       
                    
                Forms\Components\TextInput::make('note')
               // ->required()
                    
                    ->label(__("transfer.in.note"))
                   // ->rows(5)
                    ,
               
                    ])
                    ->columnSpan(1),
                    Forms\Components\Grid::make(__("transfer.in.express"))
                    ->schema([
                       
                       
    
                    ])
                    ->columns(3)
                    ->columnSpanFull()

                ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('express')
                ->label(__("transfer.in.express"))
                ->searchable(),
                // Tables\Columns\TextColumn::make('transfer_type')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                ->label(__("transfer.in.amount"))
                    
                    ,
                Tables\Columns\TextColumn::make('currency.name')
                ->label(__("transfer.in.currency"))
                    ->sortable(),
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
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                 ->label(__("transfer.in.user"))
                ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('docId')
                ->label(__("transfer.in.doc")) 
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
                    ->searchable(),
                Tables\Columns\TextColumn::make('sender_mobile')
                ->label(__("transfer.in.senderMobile"))
                ->toggleable(isToggledHiddenByDefault: true)
                ,
                Tables\Columns\TextColumn::make('receipt_name')
                ->label(__("transfer.in.receiptName"))
                ->searchable(),
                Tables\Columns\TextColumn::make('receipt_mobile')
                ->label(__("transfer.in.receiptMobile"))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('note')
                ->toggleable(isToggledHiddenByDefault: true)
                ->label(__("transfer.in.note"))
                    ,
                Tables\Columns\TextColumn::make('transfer_date')
                ->label(__("transfer.in.transferDate"))
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('state')
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'gray',
                    'approved' => 'success',
                    'paid' => 'primary',
                    'rejected' => 'danger',
                })
           //     ->getStateUsing(fn($state) => trans("transfer.states.pending"))
                ->badge()
                ->label(__("transfer.in.state"))
                  ,
                // Tables\Columns\TextColumn::make('doc_status')
                //     ->numeric()
                //     ->sortable(),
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
            ->defaultSort('created_at','desc')

            ->filters([
            ])
            ->actions([
                ActionGroup::make([
                Tables\Actions\Action::make('confirm')
                ->color("warning")
                ->label(__('transfer.confrim'))
                ->visible(fn ($record) => $record->doc_status==0)
                ->authorize('confirm')
               // ->authorize(fn ($record) => auth()->user()->can(self::$postPolicy, $record))
               ->action(function($record){
                $helper=new Accounting();
                $helper->InTransferJournal($record->id);
                $record->state->transitionTo(Approved::class);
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
            'show_other' ,
            // 'view_other',
            'create',
            'update',
            'update_other',
            'show_other' ,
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
