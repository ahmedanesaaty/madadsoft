<?php

namespace App\Filament\Clusters\CustomerSWalletClstr\Resources;

use App\Filament\Clusters\CustomerSWalletClstr;
use App\Filament\Clusters\CustomerSWalletClstr\Resources\CommistionwalletsResource\Pages;
use App\Filament\Clusters\CustomerSWalletClstr\Resources\CommistionwalletsResource\RelationManagers;
use App\Models\Account;
use App\Models\wallet\Comm_wallets;
use App\Models\Commistionwallets;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommistionwalletsResource extends Resource
{
    // protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $model = Comm_wallets::class;
    // protected static string $settings = CommWalletSetting::class;
    protected static ?int $navigationSort = 8;
    protected static ?string $model = Comm_wallets::class;
    protected static ?string $cluster = CustomerSWalletClstr::class;
    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationLabel(): string
    {
        return trans('customerWallet.commition.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('customerWallet.commition.label');
    }

    public static function getLabel(): string
    {
        return trans('customerWallet.commition.single');
    }
    // WalletResource
    public static function getNavigationGroup(): ?string
    {
        return trans('customerWallet.commition.navigation');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->label('ادخل الحد الأدني والمبلغ الأقصى ')
                ->schema([
                    TextInput::make('min_amount')
                    ->required()
                    ->default(1)
                    ->numeric()
                    ->label(' اقل مبلغ'),
                    TextInput::make('max_amount')
                    ->required()
                    ->numeric()
                    ->default(100000)
                    ->label('أكثر مبلغ '),
                ]),
            TextInput::make('com_amount')
                ->label(__("مبلغ العموله"))
                ->nullable()
                ->numeric()
                ->maxLength(191),

                Textarea::make('notes')
                ->nullable()
                ->label(__("ملاحظات "))
                ->maxLength(191),

                 ]);
    }
    protected function Accounts_options()
    {
        return  Account::pluck('name', 'id');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('min_amount')
                ->searchable()

                ->label(__("ادنى مبلغ")),
            Tables\Columns\TextColumn::make('max_amount')

                ->sortable()
                ->label(__("اقصى مبلغ")),

            Tables\Columns\TextColumn::make('com_amount')
                // ->numeric()
                ->sortable()
                ->label(__(" العموله")),
                // ->toggleable(isToggledHiddenByDefault: true),
            // Tables\Columns\TextColumn::make('updated_at')
            //     ->dateTime()
            //     ->sortable()
            //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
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
            'index' => Pages\ListCommistionwallets::route('/'),
            'create' => Pages\CreateCommistionwallets::route('/create'),
            'edit' => Pages\EditCommistionwallets::route('/{record}/edit'),
        ];
    }
}
