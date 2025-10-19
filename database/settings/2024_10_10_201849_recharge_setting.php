<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
                        $this->migrator->add('recharge.Account_South', 1); // ID حساب الشمال
                        $this->migrator->add('recharge.Account_North', 2); // ID حساب الجنوب
                        $this->migrator->add('recharge.rech_curreny', 1);//العملات
                        $this->migrator->add('recharge.cash_account', 1);//الصندوق
    }
};
