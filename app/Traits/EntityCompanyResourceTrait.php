<?php

namespace App\Traits;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

trait EntityCompanyResourceTrait
{
    //

    abstract public static function getTableActions();

    public static function form(Form $form): Form
    {


    $rows=[       
    Forms\Components\TextInput::make('name')
        ->required()
        ->label(__("mada.".self::$langGroup.".resource.name"))
        ->maxLength(300),
        // Forms\Components\Select::make('parent_id')
        // ->relationship('parent', 'name')
        // ->label(__("mada.".self::$langGroup.".resource.parent"))
        // ,
    //     Forms\Components\Select::make('currency_id')
    //     ->relationship('currency', 'name')
    //     ->label(__("mada.".self::$langGroup.".resource.currency"))
    //     ,
    // Forms\Components\Toggle::make('multi_currency')
    //    // ->required()
    //    ->label(__("mada.".self::$langGroup.".resource.multiCurrency"))
    //     ->default(false),
    // Forms\Components\Toggle::make('mid_year_balances')
    // ->label(__("mada.".self::$langGroup.".resource.midYearBalance"))
    // ->default(false)
    //     ->required(),
       
    // Forms\Components\DateTimePicker::make('destroyed_at'),
    // Forms\Components\Select::make('locale')
    // ->options([
    //     "ar_BH"=>'ARABIC',
    //     "en_GB"=>'English',
    // ])
    // ->label(__("mada.entity.resource.lang"))
    //     // ->maxLength(20)
    //     ->default('ar_BH'),
    ];
    if(self::$langGroup !='company')
    {
        $rows[]=
        Forms\Components\Select::make('currency_id')
        ->relationship('currency', 'name')
        ->label(__("mada.".self::$langGroup.".resource.currency"));
$rows[]= Forms\Components\Toggle::make('multi_currency')
// ->required()
->label(__("mada.".self::$langGroup.".resource.multiCurrency"))
 ->default(false)
;

    $rows[]= Forms\Components\Toggle::make('mid_year_balances')
    ->label(__("mada.".self::$langGroup.".resource.midYearBalance"))
    ->default(false)
        ->required();
    }

   
        $form->schema($rows);
        return $form;
           // ->columns(3)
            ;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->label(__("mada.".self::$langGroup.".resource.name"))
                ->searchable(),
                // Tables\Columns\TextColumn::make('parent.name')
                // ->label(__("mada.".self::$langGroup.".resource.parent"))

                //     ->sortable(),
                Tables\Columns\TextColumn::make('currency.name')
                ->label(__("mada.".self::$langGroup.".resource.currency"))
                ->sortable(),
             
             
                Tables\Columns\IconColumn::make('multi_currency')
                ->label(__("mada.".self::$langGroup.".resource.multiCurrency"))

                    ->boolean(),
                // Tables\Columns\IconColumn::make('mid_year_balances')
                // ->label(__("mada.".self::$langGroup.".resource.midYearBalance"))
                //     ->boolean(),
                // Tables\Columns\TextColumn::make('destroyed_at')
                //     ->dateTime()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('deleted_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('locale')
                //     ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions(self::getTableActions())
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                ]),
            ]);
    }

}
