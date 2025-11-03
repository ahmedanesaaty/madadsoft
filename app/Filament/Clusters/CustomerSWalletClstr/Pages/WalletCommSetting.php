<?php

// namespace App\Filament\Clusters\CustomerSWalletClstr\Pages;

// use App\Filament\Clusters\CustomerSWalletClstr;
// use App\Models\Comm_wallets;
// use App\Settings\CommWalletSetting;
// use Doctrine\DBAL\Schema\Schema;
// use Filament\Forms;
// use Filament\Forms\Components\Grid;
// use Filament\Forms\Components\TextInput;
// use Filament\Forms\Form;
// use Filament\Pages\SettingsPage;

// class WalletCommSetting extends SettingsPage
// {
//     protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
//     protected static ?string $model = Comm_wallets::class;
//     protected static string $settings = CommWalletSetting::class;
//     protected static ?int $navigationSort = 6;
//     // protected static ?string $cluster = CustomerSWalletClstr::class;
//     public static function getNavigationLabel(): string
//     {
//         return trans('customerWallet.setting.navigation');
//     }

//     public static function getPluralLabel(): string
//     {
//         return trans('customerWallet.setting.label');
//     }

//     public static function getLabel(): string
//     {
//         return trans('customerWallet.setting.single');
//     }

//     public static function getNavigationGroup(): ?string
//     {
//         return trans('customerWallet.setting.navigation');
//     }

//     public function form(Form $form): Form
//     {
//         return $form->schema([
//             Grid::make(2)->label('ادخل الحد الأدني والمبلغ الأقصى ')
//                 ->schema([
//                     TextInput::make('min_amount')->required()->default(1)->label(' اقل مبلغ'),
//                     TextInput::make('max_amount')->required()->default(100000)->label('أكثر مبلغ '),
//                 ]),
//             TextInput::make('Comm_amount')
//                 ->label(__("مبلغ العموله"))
//                 ->maxLength(191),
//         ]);
//     }

//     public function CommAmount()
//     {
//         return app(CommWalletSetting::class)->Comm_amount;
//     }

//     public function MinAmount()
//     {
//         return app(CommWalletSetting::class)->min_amount;
//     }

//     public function MaxAmount()
//     {
//         return app(CommWalletSetting::class)->max_amount;
//     }
// }
