<?php

namespace App\Filament\Clusters\ChargeSys\Pages;

use App\Filament\Clusters\ChargeSys;
use App\Livewire\RechargeBallance;
use App\Models\Account;
use App\Models\Currency;
use App\Settings\RechargeSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ManageRecharge extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function shouldRegisterNavigation(): bool
    {
        return false; // مخفي حتى يتم تفعيل النظام
    }

    protected static string $settings = RechargeSettings::class;

    protected static ?string $cluster = ChargeSys::class;

    protected static ?int $navigationSort = 2;
    // public function mount(): void
    // {

    // }

    public static function getNavigationLabel(): string
    {
        return trans('recharge.setting.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('recharge.setting.single');
    }

    public static function getLabel(): string
    {
        return trans('recharge.setting.label');
    }
    public function getTitle(): string
    {
        return trans('recharge.setting.label');
    }

    public function form(Form $form): Form
    {
        $clive = new RechargeBallance();
        return $form
            ->schema([
                Forms\Components\Select::make('Account_South')
                    ->label(__('حساب الشمال'))
                    // ->default('====')
                    ->default(1)
                    ->options([0 => 0] + DB::table('ifrs_accounts')->pluck('name', 'id')->toArray()) // Add null option
                    // ->options(fn() => Account::pluck('name', 'id'))
                    // ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->reactive()
                    ->afterStateUpdated(function ($set, $state) use ($clive) {
                        // Session::forget('userId');
                        Session::put('userId', 1);
                        $clive->userid = Session::get('userId');
                        Log::info('transfer ID:' . $clive->userid);
                    }),

                Forms\Components\Select::make('Account_North')
                    ->label(__('  حساب الجنوب'))
                    ->options([0 => 0] + DB::table('ifrs_accounts')->pluck('name', 'id')->toArray()) // Add null option
                    // ->options([0 => 0] + Account::pluck('name', 'id')->toArray()) // Add null option
                    // ->options(['' => ''] + Account::pluck('name', 'id')->toArray()) // Add null option
                    //  ->required()
                    ->searchable()
                    ->preload()
                    ->default(1)
                    ->live()
                    ->reactive()
                    ->afterStateUpdated(function ($set, $state) use ($clive) {
                        // Session::forget('userId');
                        Session::put('userId', 2);
                        $clive->userid = Session::get('userId');
                        Log::info('transfer ID:' . $clive->userid);
                    }),

                Forms\Components\Select::make('cash_account')
                    ->label(__('station.StationSetting.resource.Cash_account'))
                    //  ->options(function () {
                        ->options([0 => 0] + DB::table('ifrs_accounts')->pluck('name', 'id')->toArray()) // Add null option
                    // ->options([0 => 0] + Account::pluck('name', 'id')->toArray()) // Add null option
                    //  return Account::pluck('name', 'id');
                    //  })
                    ->required()
                    ->searchable()
                    ->live()
                    ->reactive()
                    ->preload(),
            ]);
    }

    protected function Accounts_options()
    {
        return  Account::pluck('name', 'id');
    }

    public function AccountNorthBill()
    {
        // Session::put('var',10);
        return app(RechargeSettings::class)->Account_North;
    }
    public function AccountsouthBill()
    {
        // Session::put('var',5);
        return app(RechargeSettings::class)->Account_South;
    }

    public function cashAccountBill()
    {
        return app(RechargeSettings::class)->cash_account;
    }

    public function currencyAccountBill()
    {
        return app(RechargeSettings::class)->rech_curreny;
    }
}
