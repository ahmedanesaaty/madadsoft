<?php

namespace App\Traits\Stocks;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use App\Models\Stocks\StockDoc;
use App\Models\Stocks\Stock;

trait InvoiceResourceTrait
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
               
            Forms\Components\Select::make('payment_type')
                ->required()
                ->label(__('invoice.paymentType'))
                ->options([1=>__('invoice.paymentCash'),2=>__('invoice.paymentInvoice')])
                ->disablePlaceholderSelection()
                ->default(1),
            Forms\Components\Select::make('location_id')
            ->label(__('invoice.location'))
                ->relationship('location', 'name')
                ->disablePlaceholderSelection()
                ->default(1)
                ->required(),
                Forms\Components\Select::make('currency_id')
                ->relationship('currency', 'name')
                ->label(__('invoice.currency'))
                ->disablePlaceholderSelection()
                ->default(1)
                ->required(),
                 Forms\Components\DatePicker::make('invoice_date')
                ->default(date(now()))
                ->locale('ar')
                ->disabledOn('edit')
                ->label(__("invoice.date")),
            Forms\Components\Select::make('party_id')
            ->label(fn()=>$this->getModel()::INVOICE_TYPE==2 ?__('invoice.purchase.party'):__('invoice.sales.party'))
            ->relationship('party', 'name')
                ,
         
            // Forms\Components\TextInput::make('transaction_id')
            //     ->numeric(),
            Forms\Components\Select::make('stock_doc_id')
           ->relationship('stock_doc',"description")
          // ->visible(fn($get)=>$get('party_id'))
           ->options(function($get){
            if($get('party_id'))
            {
                return StockDoc::where("party_id",$get('party_id'))->get()->pluck('description','id');
           
           
            }
            
            return [];
        
        })
            ->label(fn()=>$this->getModel()::INVOICE_TYPE==2 ?__('invoice.purchase.stockDoc'):__('invoice.sales.stockDoc'))
                ,
                Forms\Components\TextInput::make('note')
                ->label(__('invoice.note'))
                    ->maxLength(191)
                    ->columnSpan(2),

                ///**********Item table */
                TableRepeater::make('items')
               // ->relationship("items")
               ->relationship()
                ->label(__("invoice.items"))
                ->headers([
                // Header::make('from ')->width('150px'),
                Header::make('item_code ')->width('150px')
                ->label(__("stock.doc.itemCode"))
               
                ->markAsRequired(),
                Header::make('stock_id ')->width('150px')
                ->label(__("stock.doc.itemName"))
                ->markAsRequired(),
                Header::make('quantity')->width('150px')
                ->label(__("stock.doc.itemQty"))
               // ->markAsRequired()
                ,
                Header::make('quantity')->width('150px')
                ->label(__("stock.doc.metric")),
                Header::make('unit_price')->width('150px')
                ->label(__("invoice.doc.itemCost"))
                ->markAsRequired(),
                Header::make('unit_discount')->width('150px')
                ->label(__("invoice.doc.unitDiscount")),
                Header::make('tax_name')->width('150px')
                ->label(__("invoice.doc.taxName")),
                Header::make('unit_tax')->width('150px')
                ->label(__("invoice.doc.unitTax")),
                Header::make('total_amount')->width('150px')
                ->label(__("invoice.doc.totalAmount")),
                Header::make('total_tax')->width('150px')
                ->label(__("invoice.doc.totalTax")),

    
                    ])
               ->schema([
                    Forms\Components\TextInput::make('item_code')
                    ->disabled()
                        ,
                        ...$this->getItemSchema()
                    // Forms\Components\Select::make('stock_id')
                    //       ->relationship("stock",'id')
                    //       ->options(fn()=>Stock::with('item:name,id')->where("location_id",1)->get()->pluck('item.name','id'))
                    //     //   ->getOptionLabelUsing(function($value){
                    //     //     $stock=Stock::find($value)?->item->name;
                    //     //    // dd($stock,$value);
                    //     //   }  )
                    //       ->afterStateUpdated(function ($set, $state,$get) {
                    //         $stock=Stock::find($state);
                    //       //  dd($stock->item->tax);
                    //         $set('item_code',$stock?->sku_code ??$state);
                    //         $set('tax_rate',$stock?->item?->tax?->rate ??0);
                    //         $set('tax_name',$stock?->item?->tax?->name ??__('stock.item.notax'));
                            
                      
                    //      })
                    //      ->live()
                     ,
                           Forms\Components\Hidden::make('tax_rate')
                           ->default(0)
                           ,
                           Forms\Components\TextInput::make('quantity')
                           //    ->label('commisson')
                           ->live(onBlur: true)
                           //->afterStateUpdated([$this, 'calculateTotal']),
                          ->afterStateUpdated(fn($set,$get,$state)=>$this->calculateTotal($set,$get))
                               ->numeric(),
                          Forms\Components\TextInput::make('metric')
                          ->disabled(),
                           Forms\Components\TextInput::make('unit_price')
                           ->live(onBlur: true)
                          ->afterStateUpdated(fn($set,$get,$state)=>$this->calculateTotal($set,$get))
                            ->numeric(),
                            Forms\Components\TextInput::make('unit_discount')
                               //    ->label('commisson')
                                   ->numeric(),
                                   Forms\Components\TextInput::make('tax_name')
                                   //    ->label('commisson')
                                   ->disabled()
                                       ,
                              Forms\Components\TextInput::make('unit_tax_amount')
                                   ->disabled()
                                  ->numeric(),
                          
                           Forms\Components\TextInput::make('total_cost')
                           ->disabled()
                               ->numeric()
                               //->afterStateUpdated(fn (callable $set) => $this->calculateTotal($set))
                               ,
                               Forms\Components\TextInput::make('total_tax')
                               //    ->label('commisson')
                               ->disabled()
                                   ->numeric(),
                            //    Forms\Components\Hidden::make('location_id')
                            //    ->default(fn($get)=>$get('../../location_id'))
                          //  ->hidden(true)
    
                        ])
                       
               ->emptyLabel(__("stock.doc.emptyItem"))
               ->streamlined()
               ->createItemButtonLabel(__("invoice.doc.addItem"))
               
               ->minItems(1)
               ->reorderable(false)
               ->columnSpanFull()
               ->columns(10)
               ->reactive()
                ->afterStateUpdated(function ($state, $get, $set) {
                           
                            $total_amount =collect($state)->sum(fn ($item) => $item['total_cost']); // array_sum(array_column($items, 'total_cost'));
                            $total_tax =collect($state)->sum(fn ($item) => $item['total_tax']);
                            
                            $set('invoice_amount',  $total_amount);
                            $set('tax_amount',  $total_tax);
                            $set('grand_total',  $total_amount + $total_tax);
                        }),

                /*******item table */

                Forms\Components\Grid::make(3)
                ->schema([


                    Forms\Components\Grid::make(2)
                    ->schema([
                        // Forms\Components\TextInput::make('note')
                        // ->label(__('invoice.note'))
                        //     ->maxLength(191),
                    ])->columns(1)
                    ->columnSpan(2),

                    Forms\Components\Grid::make(1)
                    ->schema([
                        Forms\Components\TextInput::make('invoice_amount')
                        ->label(__('invoice.amount'))
                          //  ->required()
                            ->numeric()
                            ->disabled()
                            ->default(0.00),
                        Forms\Components\TextInput::make('tax_amount')
                        ->label(__('invoice.taxAmount'))
                            ->numeric()
                            ->disabled()
                            ->default(0.00),
                            Forms\Components\TextInput::make('grand_total')
                            ->label(__('invoice.grandTotal'))
                                ->numeric()
                                ->disabled()
                                ->default(0.00),

                    ])->columns(1)
                    ->columnSpan(1)

                ])->columnSpanFull()
                    ])
                    ->columns(4);

    }
  
    public  function calculateTotal(callable $set,$get)
    {
  
        if($get('quantity') && $get("unit_price") && $get("stock_id") )
        {
          $set('unit_tax_amount',$get("unit_price") * $get("tax_rate"));
          $set('total_cost',$get("quantity") * $get("unit_price"));
          $set('total_tax',$get("quantity") *  $get("unit_price") * $get("tax_rate"));
        }
    }

    protected  function getItemSchema()
    {
        
        if($this->getModel()::INVOICE_TYPE==2)
        return 
        [
         Forms\Components\Select::make('item_id')
                        ->relationship("item",'name')
                        ->afterStateUpdated(function ($set, $state,$get) {
                                    $item=Item::find($state);
                                $set('item_code',$item?->sku_code ??$state);
                                $set('metric',$item?->metric->name ??$state);
                                $set('tax_rate',$item?->tax?->rate ??0);
                                $set('tax_name',$item?->tax?->name ??__('stock.item.notax'));
                                 })
                                 ->live()
                                ->searchable()
        ];
        return 
        [
            Forms\Components\Select::make('stock_id')
                          ->relationship("stock",'id')
                          ->options(fn()=>Stock::with('item:name,id')->where("location_id",1)->get()->pluck('item.name','id'))
                        //   ->getOptionLabelUsing(function($value){
                        //     $stock=Stock::find($value)?->item->name;
                        //    // dd($stock,$value);
                        //   }  )
                          ->afterStateUpdated(function ($set, $state,$get) {
                            $stock=Stock::find($state);
                          //  dd($stock->item->tax);
                            $set('item_code',$stock?->sku_code ??$state);
                            $set('tax_rate',$stock?->item?->tax?->rate ??0);
                            $set('tax_name',$stock?->item?->tax?->name ??__('stock.item.notax'));
                            $set('metric',$stock?->item?->metric->name ??$state);
                            
                      
                         })
                ->live()
                ->searchable()
        ];
    }
 

}
