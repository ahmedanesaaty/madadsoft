<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\AccountResource\Pages;
use App\Filament\App\Resources\Accounting\AccountResource\RelationManagers;
use App\Models\Accounts\Account;
use App\Models\Accounts\Category;
use App\Models\Branch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Set;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use App\Filament\Clusters\Accounting;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'المحاسبة';
  public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        if (!$tenant) return false;

        return $tenant->hasModuleAccess(\App\Enums\SystemModule::ACCOUNTING);
        // ?? false;
    }
    protected static ?int $navigationSort = 6;
    // protected static ?string $navigationParentItem = 'Accounting';

    public static function getNavigationLabel(): string
    {
        return trans('mada.account.navigation');
    }
    // public static function getNavigationParentItem(): ?string
    // {
    //     return __('mada.navigation.accounting');
    // }
    public static function getPluralLabel(): string
    {
        return trans('mada.account.label');
    }

    public static function getLabel(): string
    {
        return trans('mada.account.single');
    }
    public function getTitle(): string
    {
        return trans('filament-users::user.resource.title.resource');
    }
    public static function getNavigationGroup(): ?string
    {
       // return config('filament-users.group');
        return trans('mada.navGroups.settingAccount');
    }

    public static function form(Form $form): Form
    {
        //dd(Account::query()->toSql());

        // dd(Auth::user()->currentTeam);
        // $user->current_team_id
        return $form
            ->schema([
                //  Forms\Components\Select::make('entity_id')
                // ->relationship('entity', 'name')
                // ->required(),
                Forms\Components\TextInput::make('name')
                ->required()
                ->label(__("mada.account.resource.name"))
                ->maxLength(255),

                Forms\Components\Select::make('category_id')
                ->relationship('category', 'name')
                ->required()
                ->label(__("mada.account.resource.category"))
                ->live()
               // ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))

                ->afterStateUpdated(function (Set $set,?string $state) {
                   if(!$state)
                   return;
                    $cat=Category::find($state);
                    $set('account_type', $cat->category_type);
                    // if($cat->is_debit_limited)
                    // $set('debit_limit', $cat->debit_limit);
                }),
                Forms\Components\Select::make('entity_id')

                ->options(function () {
                   $branches =Branch::pluck('name', 'id')->toArray();
                    // ->where("company_id", Auth::user()->entity->company_id)->get();

                   // dd( $branches);
                  return [Auth::user()->currentTeam->id => __("mada.account.allBranchs"),...$branches];

                    })
                    // ->relationship("branch",'name')
                    ->disablePlaceholderSelection()
                    ->visible(fn()=>Auth::user()->user_type==2)
                    ->label(__("mada.account.resource.entity")),

                Forms\Components\Select::make('currency_id')
                    ->relationship('currency', 'name')
                    ->default(fn() => Auth::user()->currentTeam->currency_id)
                    ->label(__("mada.account.resource.currency"))
                    ,
                    Forms\Components\TextInput::make('account_type')
                    // ->options(function () {
                    //     $types = config('ifrs.accounts'); // Assume you have roles defined in your config
                    //     return collect($types)->map(function ($type,$key) {
                    //         return trans($type);
                    //     });
                    // })
                    ->label(__("mada.account.resource.accountType"))
                    ->readOnly()
                   // ->default(function($get,$set){ print("catid:".$get('category_id'));})
                   ,
                   Forms\Components\TextInput::make('mobile')
                   // ->required()
                   ->visible(function ( $get) {
                    if(!$get('category_id'))
                    return false;
                    $cat=Category::find($get('category_id'));
                    return in_array($cat->category_type,[Account::PAYABLE,Account::RECEIVABLE])?true:false;


                 })

                   ->label(__("mada.account.resource.mobile"))
                 ->length(9)
                   ,

                //    Forms\Components\TextInput::make('debit_limit')
                //    // ->required()
                //    ->visible(fn($get)=>$get('debit_limit'))
                //    ->label(__("mada.account.resource.debitLimit"))
                //    ->default(0)
                //    ->numeric(),

                    // Forms\Components\Select::make('security_level')
                    // // ->minValue(1)
                    // // ->maxValue(6)
                    // ->default(1)
                    // ->options(function () {
                    //     $types = config('ifrs.security_levels'); // Assume you have roles defined in your config
                    //     return collect($types)->map(function ($type) {
                    //         return trans('mada.security.'.$type);
                    //     });
                    // })
                    // // ->required()
                    // ->label(__("mada.account.resource.securityLevel"))
                    // // ->numeric()
                    //  ,

                // Forms\Components\TextInput::make('code')

                //     ->numeric(),

                Forms\Components\Textarea::make('description')
                    ->maxLength(1000)
                    ->rows(5)
                    ->columnSpanFull()
                    ->label(__("mada.account.resource.description"))

               //
                 //->required()
                 ,
                // Forms\Components\DateTimePicker::make('destroyed_at'),
            ])
            ->columns(3)
            ;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('code')
                ->label(__("mada.account.resource.code"))
                ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                ->label(__("mada.account.resource.name"))
                    ->searchable(),

                    Tables\Columns\TextColumn::make('mobile')
                    ->label(__("mada.account.resource.mobile"))
                        ->searchable(),
                    Tables\Columns\TextColumn::make('currency.name')
                    ->label(__("mada.account.resource.currency"))
                        ->sortable(),

                    Tables\Columns\TextColumn::make('category.name')
                    ->label(__("mada.account.resource.category"))
                        ->sortable(),
                        Tables\Columns\TextColumn::make('account_type')
                ->label(__("mada.account.resource.accountType")),
                Tables\Columns\TextColumn::make('description')
                ->label(__("mada.account.resource.description"))
                ->toggleable(isToggledHiddenByDefault: true)
                    ,
                    Tables\Columns\TextColumn::make('entity.name')
                    ->label(__("mada.account.resource.entity"))

                        ->toggleable(isToggledHiddenByDefault: true),

                // Tables\Columns\TextColumn::make('destroyed_at')
                //     ->dateTime()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('deleted_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->defaultSort('created_at','desc')

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                // Tables\Actions\Action::make('transaction')

                // ->label(__("mada.account.transaction"))
                // ->url(fn ($record) => route('filament.admin.accounting.resources.accounts.report', ['record' => $record]))
                // ->icon('heroicon-o-eye'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccounts::route('/'),
            // 'create' => Pages\CreateAccount::route('/create'),
            'view' => Pages\ViewAccount::route('/{record}'),
            // 'report' => Pages\StatementReport::route('/{record}/report'),
            'edit' => Pages\EditAccount::route('/{record}/edit'),
        ];
    }
}
