<?php

namespace App\Traits;

use App\Models\wallet\CustomerWallet;
use App\Models\wallet\Wallet_transaction;
use App\Models\wallet\Wallet_transefer;
use App\Models\wallet\WalletMultiCurrency;
use App\Models\wallet\Wallets;

trait Wallets_RelationTrait
{

    public function CustomerWallet ()
    {
        return $this->hasMany(CustomerWallet::class);
    }

    public function Wallet_transaction ()
    {
        return $this->hasMany(Wallet_transaction::class);
    }
    public function Wallets ()
    {
        return $this->hasMany(Wallets::class);
    }
    public function Wallet_transefer ()
    {
        return $this->hasMany(Wallet_transefer::class);
    }
    
    public function WalletMultiCurrency ()
    {
        return $this->hasMany(WalletMultiCurrency::class);
    }

}
