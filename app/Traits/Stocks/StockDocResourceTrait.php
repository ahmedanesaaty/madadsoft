<?php

namespace App\Traits\Stocks;
use App\Models\Stocks\StockDocItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use App\Models\Items\Item;
use App\Models\Stocks\Stock;
trait StockDocResourceTrait
{
    //

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

            Forms\Components\Fieldset::make()
                ->label(__("stock.doc.set"))
                ->schema([


                            //     Forms\Components\Select::make('stockable_type')
                            // ->options(fn()=>config('plus.StockDocs'))
                            // ->label(__("stock.doc.transactionType"))
                            // ->required()
                            // //->maxLength(191)
                            // ,
                            // // Forms\Components\TextInput::make('stockable_id')
                            // //     ->required()
                            // //     ->numeric(),

                            // Forms\Components\TextInput::make('operation_type')
                            //     ->required()
                            //     -
                            //     ->numeric()
                            //     ->default(1),
                            // Forms\Components\Select::make('transaction_type')
                            // ->options(fn()=>[1=>__("stock.doc.opening"),2=>__("stock.doc.adjustment")])
                            // ->label(__("stock.doc.transactionType")),
                            Forms\Components\Select::make('location_id')
                            ->relationship('location', 'name')
                            ->label(__("stock.doc.location"))
                            ->required(),



                            Forms\Components\TextInput::make(name: 'ref_id')
                        //  ->required()
                            ->label(__("stock.doc.ref"))
                            ,
                            Forms\Components\DatePicker::make('transaction_date')
                            ->default(date(now()))
                            ->locale('ar')
                            ->disabledOn('edit')
                            ->label(__("stock.doc.transactionDate"))
                        ->required(),
                        Forms\Components\TextInput::make('description')
                        ->label(__("stock.doc.transactionDescription"))
                        ->maxLength(191)
                        ->columnSpan(2)
                        ->required(),
                ])
                ->columns(3),
              TableRepeater::make('items')
                    ->relationship("items")
                    ->label(__("stock.doc.items"))
                    ->headers([
                    // Header::make('from ')->width('150px'),
                    Header::make('item_code ')->width('70px')
                    ->label(__("stock.doc.itemCode"))

                    ->markAsRequired(),
                    Header::make('item_id ')->width('150px')
                    ->label(__("stock.doc.itemName"))
                    ->markAsRequired(),

                    Header::make('quantity')->width('50px')
                    ->label(__("stock.doc.itemQty"))
                   // ->markAsRequired()
                    ,
                    Header::make('metric ')->width('50px')
                    ->label(__("stock.doc.metric")),
                    Header::make('cost')->width('50px')
                    ->label(__("stock.doc.itemCost"))
                    ->markAsRequired(),
                    Header::make('totalCost')->width('50px')
                    ->label(__("stock.doc.totalCost"))

                        ])
                   ->schema([
                                Forms\Components\TextInput::make('item_code')
                                ->disabled()

                                    ,
                              ...self::getItemSchema()
                           //    ->label('to')
                               ,
                               // Forms\Components\Select::make('commission_type')
                               // // ->minValue(1)
                               // // ->maxValue(6)
                               // ->default(1)
                               // ->options(fn () =>[1=>"amount",2=>"percent"])
                               // // ->required()
                               // ->label(__("mada.account.resource.comType")),
                               Forms\Components\TextInput::make('quantity')
                           //    ->label('commisson')
                               ->numeric(),
                               Forms\Components\TextInput::make('metric')
                               //    ->label('commisson')
                                   //->numeric()
                                   ->disabled()
                                   ,
                               Forms\Components\TextInput::make('cost')
                               //    ->label('commisson')
                                   ->numeric()
                                   ->afterStateUpdated(function($set,$get){
                                    if($get('quantity') && $get('cost') )
                                    $set('total_cost',$get('quantity') * $get('cost'));
                                   })
                                   ->live(),
                                   Forms\Components\TextInput::make('total_cost')
                                   ->disabled()
                                     //  ->numeric()
                                       //->afterStateUpdated(fn (callable $set) => $this->calculateTotal($set))
                                       ,
                                   Forms\Components\Hidden::make('location_id')
                                   ->default(fn($get)=>$get('../../location_id'))
                              //  ->hidden(true)

                            ])

                   ->emptyLabel(__("stock.doc.emptyItem"))
                   ->streamlined()
                   ->createItemButtonLabel(__("stock.doc.addItem"))

                   ->minItems(1)
                   ->reorderable(false)
                   ->columnSpanFull()
                   ->columns(5)


                // Forms\Components\TextInput::make('location_id')
                //     ->required()
                //     ->numeric(),
                // Forms\Components\TextInput::make('user_id')
                //     ->numeric(),
                // Forms\Components\TextInput::make('doc_status')
                //     ->numeric()
                //     ->default(0),
            ])->columns(3)
           ;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('stockable_type')
                //     ->searchable(),
                // Tables\Columns\TextColumn::make('stockable_id')
                //     ->numeric()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('operation_type')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('transaction_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('transaction_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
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
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
protected static function getItemSchema()
    {

    if(static::$model::OperationType()==1)
        return
        [
         Forms\Components\Select::make('item_id')
                                  ->relationship("item",titleAttribute: 'name')
                                  ->afterStateUpdated(function ($set, $state,$get) {
                                    $item=Item::find($state);
                                 //   dd( $item->metric);
                                $set('item_code',$item?->sku_code ??$state);
                                $set('metric',$item?->metric->name ??$state);
                                 })
                                 ->live()
                                // ->searchable()
        ];

        return
        [
            Forms\Components\Select::make('stock_id')
            ->relationship("stock",titleAttribute: 'id')
            ->options(fn()=>Stock::with('item:name,id')->where("location_id",1)->get()->pluck('item.name','id'))
            ->afterStateUpdated(function ($set, $state,$get) {
              $stock=Stock::find($state);
            // dd($stock->item->metric);
              $set('item_code',$stock?->sku_code ??$state);
              $set('metric',$stock->item->metric->symbol ??'no unit');
            //   $set('tax_name',$stock?->item?->tax?->name ??"no tax");


           })
           ->live()
        ];
    }
}
