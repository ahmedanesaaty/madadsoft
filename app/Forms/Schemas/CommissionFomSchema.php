<?php
namespace App\Forms\Schemas;

use Filament\Forms;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use App\Filament\Blocks\CommissionTableBlock;
class CommissionFomSchema
{
    public static function get(): array
    {
        return [

            CommissionTableBlock::getCommissionTable("commission_table")
        //     TableRepeater::make('commission_table')
        //     ->headers([
        //     // Header::make('from ')->width('150px'),
        //     Header::make('to ')->width('200px')
        //     ->markAsRequired(),
        //    //  Header::make('comm type')->width('250px')
        //    //  ->markAsRequired(),
        //     Header::make('commission')->width('200px')
        //     ->markAsRequired(),

        //         ])
        //    ->schema([

        //                Forms\Components\TextInput::make('to_amount')
        //                ->label('to')
        //                ->numeric(),
        //                // Forms\Components\Select::make('commission_type')
        //                // // ->minValue(1)
        //                // // ->maxValue(6)
        //                // ->default(1)
        //                // ->options(fn () =>[1=>"amount",2=>"percent"])
        //                // // ->required()
        //                // ->label(__("mada.account.resource.comType")),
        //                Forms\Components\TextInput::make('com')
        //                ->label('commisson')
        //                ->numeric(),

        //             ])
        //    ->emptyLabel('There are no users registered.')
        //    ->streamlined()
        //    ->default([
        //     ["to_amount"=>50000,"com"=>150],
        //     ["to_amount"=>100000,"com"=>200],
        //     ["to_amount"=>200000,"com"=>250],
        //     ["to_amount"=>300000,"com"=>300],
        //     ["to_amount"=>500000,"com"=>340],
        // ])
        //    ->createItemButtonLabel('Add amount range')
        //    ->minItems(1)
        //    ->reorderable(false)
        //    ->columnSpanFull()
        //    ->columns(3)
        ,
         Forms\Components\TextInput::make('big_amount_percent')
           ->label('big amount percent')
           ->default(0.45)
           ->numeric(),
        ];
    }
}
