<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

use App\Settings\AccountSetting;
use App\Models\Accounts\Category;
use App\Models\Accounts\Account;
use Illuminate\Support\Facades\Auth;

trait CompanySettingTrait
{
    //

    protected static function bootCompanySettingTrait()
    {
        static::created(function ($branch) {
            // Add default settings for this new branch
            $branch->addDefaultSettings();
        });
    }

    public function addDefaultSettings()
    {
        // $user=Auth::user();
        $cashAcc_category = Category::create(['name' => 'حسابات الصناديق والبنوك', 'category_type' => 'BANK', "entity_id" => $this->id, 'company_id' => $this->id]);
        $targetAcc_category = Category::create(['name' => 'حسابات الشبكات والجهات', 'category_type' => 'CURRENT_LIABILITY', "entity_id" => $this->id, 'company_id' => $this->id]);
        $customerAcc_category = Category::create(['name' => 'حسابات العملاء ', 'category_type' => 'RECEIVABLE', "entity_id" => $this->id, 'company_id' => $this->id]);
        $control_category = Category::create(['name' => 'الحسابات الوسيطة', 'category_type' => 'CONTROL', "entity_id" => $this->id, 'company_id' => $this->id]);
        $rev_category = Category::create(['name' => 'الإيرادات المباشرة', 'category_type' => 'OPERATING_REVENUE', "entity_id" => $this->id, 'company_id' => $this->id]);
        $transfer = Account::create(['name' => 'حساب الحوالات', 'category_id' => $control_category->id, 'account_type' => 'CONTROL', 'currency_id' => $this->currency_id, "entity_id" => $this->id, 'company_id' => $this->id]);
        $sellbuy = Account::create(['name' => 'حساب البيع والشراء', 'category_id' => $control_category->id, 'account_type' => 'CONTROL', 'currency_id' => $this->currency_id, "entity_id" => $this->id, 'company_id' => $this->id]);
        $revAcc = Account::create(['name' => ' حساب خدمات التحويل', 'category_id' => $rev_category->id, 'account_type' => 'OPERATING_REVENUE', 'currency_id' => $this->currency_id, "entity_id" => $this->id, 'company_id' => $this->id]);
        $cashAcc = Account::create(['name' => 'حساب الصندوق الرئيسي', 'category_id' => $cashAcc_category->id, 'account_type' => 'BANK', 'currency_id' => $this->currency_id, "entity_id" => $this->id, 'company_id' => $this->id]);

        DB::table('settings')->insert(
            [
                [
                    'group' => "company0{$this->id}",
                    'name' => 'transfer',
                    'payload' => json_encode($transfer->id), // Store the value as JSON
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'group' => "company0{$this->id}",
                    'name' => 'sell_buy',
                    'payload' => json_encode($sellbuy->id), // Store the value as JSON
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'group' => "company0{$this->id}",
                    'name' => 'comm_account',
                    'payload' => json_encode($revAcc->id), // Store the value as JSON
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'group' => "company0{$this->id}",
                    'name' => 'cashAcc_category',
                    'payload' => json_encode($cashAcc_category->id), // Store the value as JSON
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'group' => "company0{$this->id}",
                    'name' => 'targetAcc_category',
                    'payload' => json_encode($targetAcc_category->id), // Store the value as JSON
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'group' => "company0{$this->id}",
                    'name' => 'customerAcc_category',
                    'payload' => json_encode($customerAcc_category->id), // Store the value as JSON
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]
        );
    }
}
