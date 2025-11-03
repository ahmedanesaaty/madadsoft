<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('account.transfer',1);
        $this->migrator->add('account.sell_buy',1);
        $this->migrator->add('account.comm_account',1);
        $this->migrator->add('account.cashAcc_category',1);
        $this->migrator->add('account.targetAcc_category',1);
        $this->migrator->add('account.customerAcc_category',1);

    }
};
