<?php

namespace App\Filament\Clusters\CustomerSWalletClstr\Pages;

use App\Filament\Clusters\CustomerSWalletClstr;
use App\Models\Account;
use App\Settings\walletSettings as SettingsWalletSettings;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;
use Illuminate\Support\Facades\DB;

class WalletSettings extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    // protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $settings = SettingsWalletSettings::class;
    protected static ?int $navigationSort = 9;
    protected static ?string $cluster = CustomerSWalletClstr::class;
    public static function getNavigationLabel(): string
    {
        return trans('customerWallet.AccountSetting.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('customerWallet.AccountSetting.label');
    }

    public static function getLabel(): string
    {
        return trans('customerWallet.AccountSetting.single');
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('customerWallet.AccountSetting.navigation');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('  تهيئة الحسابات')->schema([
                    Grid::make(1)->schema([
                        Forms\Components\Select::make('wallet_Account')
                            ->label(__('حساب ايداعات الرحلات'))
                            ->options([0 => 0] + DB::table('ifrs_accounts')->pluck('name', 'id')->toArray()) // Add null option
                            ->required()
                            ->searchable()
                            ->live()
                            ->reactive()
                            ->preload(),
                        //حساب العمولات
                        Forms\Components\Select::make('wallet_Comm_Account')
                            ->label(__('حساب عمولات الأيداع'))
                            ->options([0 => 0] + DB::table('ifrs_accounts')->pluck('name', 'id')->toArray()) // Add null option
                            ->required()
                            ->searchable()
                            ->live()
                            ->reactive()
                            ->preload(),

                        // ===============//

                        Forms\Components\TextInput::make('Offer_Comm')
                            ->label('عمولات تسديد الباقات (%)')
                            ->numeric()
                            ->required()
                            ->default(2) // Default value for new installations
                            ->helperText('Set the wallet commission as a percentage (e.g., 2 for 2%).'),
                    ]),
                ]),
            ]);
    }

    public function Offer_Comm()
    {
        return app(SettingsWalletSettings::class)->Offer_Comm;
    }
    public function wallet_Account()
    {
        return app(SettingsWalletSettings::class)->wallet_Account;
    }
    public function wallet_Comm_Account()
    {
        return app(SettingsWalletSettings::class)->wallet_Comm_Account;
    }
}
