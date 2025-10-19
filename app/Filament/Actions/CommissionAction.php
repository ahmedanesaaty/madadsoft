<?php
namespace App\Filament\Actions;

use Filament\Tables\Actions\Action;

use App\Forms\Schemas\CommissionFomSchema;
use Filament\Forms;
use App\Filament\Blocks\CommissionTableBlock;
use App\Models\CommissionGroup;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;

class CommissionAction extends Action
{

    public static function make(?string $name = "commaction"): static
    {
        return parent::make($name)
            ->label(__('commission.group.commissionAction'))
        //    ->icon('heroicon-o-download')
            // ->color('primar')
            ->form(static::getFormSchema())
            ->fillForm(fn ($record) =>[
                "exp_com_group"=> $record->commission?->exp_com_group,
                'imp_com_group' => $record->commission?->imp_com_group,
                'imp_commission_table' => $record->commission?->imp_commission_table,
                'exp_commission_table' => $record->commission?->exp_commission_table,
                'imp_amount_percent' => $record->commission?->imp_amount_percent,
                'exp_amount_percent' => $record->commission?->exp_amount_percent,
            ])
            ->modalWidth('7xl')
            ->action(fn ($data,$record) => static::saveCommission($data,$record))
            ->requiresConfirmation()
            ;
    }

    public static function saveCommission($data,$record)
    {
        //dd($data);

        if ($record->commission) {
            $record->commission()->delete();
            $record->commission()->create($data);
            // The user has an image
        } else {
            // The user does not have an image
            $record->commission()->create($data);
        }
        // Logic for exporting the data
        // This can be tailored to your use case (e.g., CSV, Excel export, etc.)
      //  dd($data);
    }

    public static function getFormSchema()
    {
        return [
            Forms\Components\Fieldset::make("Imp_commission")
            ->label(__("commission.action.importCommission"))
            ->columnSpanFull()
            ->schema([


                Forms\Components\Select::make('imp_com_group')
                ->label(__("commission.action.importComGroup"))
                   ->options(function () {
                   return CommissionGroup::where('commission_type',1)->pluck('name', 'id');

                   })
                   ->columnSpanFull()
                   ->suffixAction(function () {
                    return Forms\Components\Actions\Action::make('generate')
                        ->label('customize')
                        ->label(__("commission.action.customize"))
                        ->icon('heroicon-m-clipboard')
                        ->visible(fn($get)=>$get('imp_commission_table')==null)
                      //  ->requiresConfirmation()
                        ->color('primary')
                        ->action(function ($record,$set,$get) {
                            if($get('imp_com_group'))
                            {
                             //   $this->custom_import=true;
                                $com_group=CommissionGroup::where('id',$get('imp_com_group'))->first();
                                $set('imp_commission_table', $com_group->commission_table);
                                $set('imp_amount_percent', $com_group->big_amount_percent);



                            }
                        });
                })
                ->required()
                ->searchable()
                ->preload(),

                TableRepeater::make('imp_commission_table')
                ->label(__("commission.group.resource.commissionTable"))
                ->visible(fn($get)=>$get('imp_commission_table'))
                ->headers([
                // Header::make('from ')->width('150px'),
                Header::make('to ')->width('200px')
                ->label(__("commission.group.resource.toAmount"))

                ->markAsRequired(),
               //  Header::make('comm type')->width('250px')
               //  ->markAsRequired(),
                Header::make('commission')->width('200px')
                ->label(__("commission.group.resource.commissionAmount"))
                ->markAsRequired(),

                    ])
               ->schema([

                           Forms\Components\TextInput::make('to_amount')
                        //    ->label('to')
                           ->numeric(),
                           // Forms\Components\Select::make('commission_type')
                           // // ->minValue(1)
                           // // ->maxValue(6)
                           // ->default(1)
                           // ->options(fn () =>[1=>"amount",2=>"percent"])
                           // // ->required()
                           // ->label(__("mada.account.resource.comType")),
                           Forms\Components\TextInput::make('com')
                        //    ->label('commisson')
                           ->numeric(),

                        ])
                ->emptyLabel(__("commission.group.resource.emptyAmount"))
               ->streamlined()
            //    ->default([
            //     ["to_amount"=>50000,"com"=>150],
            //     ["to_amount"=>100000,"com"=>200],
            //     ["to_amount"=>200000,"com"=>250],
            //     ["to_amount"=>300000,"com"=>300],
            //     ["to_amount"=>500000,"com"=>340],
            // ])
               ->createItemButtonLabel(__("commission.group.resource.addNewAmount"))

               ->minItems(1)
               ->reorderable(false)
               ->columnSpanFull()
               ->columns(3),
               Forms\Components\TextInput::make('imp_amount_percent')
               ->label(__("commission.group.resource.bigAmount"))



               ->visible(fn($get)=>$get('imp_amount_percent')!=0)
               ->default(0.45)
               ->columnSpanFull()
               ->numeric(),


               Forms\Components\Actions::make([
                Forms\Components\Actions\Action::make('clear_custom')
                ->visible(fn($get)=>$get('imp_commission_table'))
                ->color('danger')
                ->extraAttributes(['class' => 'whitespace-nowrap'])
                ->label(__("commission.action.clearCustom"))
                    ->action(function (Forms\Get $get, Forms\Set $set) {
                        $set('imp_commission_table',null);
                                $set('imp_amount_percent', null);
                    })
                    ])
               ]),
               Forms\Components\Fieldset::make("Exp_commission")
               ->label(__("commission.action.exportCommission"))
               ->schema([
                Forms\Components\Select::make('exp_com_group')
                ->label(__("commission.action.exportComGroup"))
                ->columnSpanFull()
                   ->options(function () {
                   return CommissionGroup::where('commission_type',2)->pluck('name', 'id');
                   })
                   ->suffixAction(function () {
                    return Forms\Components\Actions\Action::make('generate')
                    ->label(__("commission.action.customize"))
                        ->visible(fn($get)=>$get('exp_commission_table')==null)
                        ->icon('heroicon-m-clipboard')
                        ->action(function ($record,$set,$get) {
                            if($get('exp_com_group'))
                            {
                             //   $this->custom_import=true;
                                $com_group=CommissionGroup::where('id',$get('exp_com_group'))->first();
                                $set('exp_commission_table', $com_group->commission_table);
                                $set('exp_amount_percent', $com_group->big_amount_percent);
                            }
                        });
                })
                ->required()
                ->searchable()
                ->preload(),
                TableRepeater::make('exp_commission_table')
                ->label(__("commission.group.resource.commissionTable"))
                ->visible(fn($get)=>$get('exp_commission_table'))
                ->headers([
                // Header::make('from ')->width('150px'),
                Header::make('to ')->width('200px')
                ->label(__("commission.group.resource.toAmount"))
                ->markAsRequired(),
               //  Header::make('comm type')->width('250px')
               //  ->markAsRequired(),
                Header::make('commission')->width('200px')
                ->label(__("commission.group.resource.commissionAmount"))
                ->markAsRequired(),
                    ])
               ->schema([

                           Forms\Components\TextInput::make('to_amount')
                           ->numeric(),
                           // Forms\Components\Select::make('commission_type')
                           // // ->minValue(1)
                           // // ->maxValue(6)
                           // ->default(1)
                           // ->options(fn () =>[1=>"amount",2=>"percent"])
                           // // ->required()
                           // ->label(__("mada.account.resource.comType")),
                           Forms\Components\TextInput::make('com')
                           ->numeric(),

                        ])
                        ->emptyLabel(__("commission.group.resource.emptyAmount"))
                        ->streamlined()
                     //    ->default([
                     //     ["to_amount"=>50000,"com"=>150],
                     //     ["to_amount"=>100000,"com"=>200],
                     //     ["to_amount"=>200000,"com"=>250],
                     //     ["to_amount"=>300000,"com"=>300],
                     //     ["to_amount"=>500000,"com"=>340],
                     // ])
                        ->createItemButtonLabel(__("commission.group.resource.addNewAmount"))
               ->minItems(1)
               ->reorderable(false)
               ->columnSpanFull()
               ->columns(3),
               Forms\Components\TextInput::make('exp_amount_percent')
               ->visible(fn($get)=>$get('exp_amount_percent')!=0)
               ->label(__("commission.group.resource.bigAmount"))
               ->default(0.45)
               ->numeric(),
               ])
                // CommissionTableBlock::getCommissionTable('imp_commission_table'),

                // CommissionTableBlock::getCommissionTable('exp_commission_table'),

                // Forms\Components\TextInput::make('exp_amount_percent')
                // ->label('big amount percent')
                // ->default(0.45)
                // ->numeric(),
                // Forms\Components\TextInput::make('imp_amount_percent')
                // ->label('big amount percent')
                // ->default(0.45)
                // ->numeric(),
        ];
    }
}
