<?php

namespace App\Traits;

use App\Models\Accounts\Currency;
use App\Models\Accounts\ReportingPeriod;
use App\Models\Accounts\ExchangeRate;
use Carbon\Carbon;
use App\Models\Accounts\Category;
use App\Models\Accounts\Account;
use Illuminate\Support\Facades\DB;

trait AssignCompanyReportingCurrencyTrait
{
    //
    public static function bootAssignCompanyReportingCurrencyTrait()
    {
        static::created(function ($record) {

            DB::transaction(function () use ($record) {

                $currency = Currency::create([
                    'name'          => 'ريال يمني',
                    'currency_code' => 'YER',
                    'entity_id'     => $record->id,
                ]);

                $rate = ExchangeRate::create([
                    'rate'        => 1,
                    'valid_from'  => Carbon::now(),
                    'currency_id' => $currency->id,
                    'entity_id'   => $record->id,
                ]);

                $period = ReportingPeriod::create([
                    'period_count'  => 1,
                    'calendar_year' => date("Y"),
                    'entity_id'     => $record->id,
                ]);

                // مهم لـ SQL Server: لا نستخدم save() العام هنا
                // حتى لا يصبح id أو created_at Dirty.
                $record->updateQuietly([
                    'currency_id' => $currency->id,
                ]);

                $cashAcc_category = Category::create([
                    'name'          => 'حسابات الصناديق ',
                    'category_type' => 'BANK',
                    'entity_id'     => $record->id,
                ]);

                Category::create([
                    'name'          => 'حسابات البنوك',
                    'category_type' => 'BANK',
                    'entity_id'     => $record->id,
                ]);

                Category::create([
                    'name'          => 'الحسابات المدينة- العملاء ',
                    'category_type' => 'RECEIVABLE',
                    'entity_id'     => $record->id,
                ]);

                Category::create([
                    'name'          => 'الحسابات الوسيطة',
                    'category_type' => 'CONTROL',
                    'entity_id'     => $record->id,
                ]);

                $revenue_category = Category::create([
                    'name'          => 'الإيرادات العامة',
                    'category_type' => 'OPERATING_REVENUE',
                    'entity_id'     => $record->id,
                ]);

                Category::create([
                    'name'          => 'الحسابات الدائنة-موردون  ',
                    'category_type' => 'PAYABLE',
                    'entity_id'     => $record->id,
                ]);

                $expense_category = Category::create([
                    'name'          => 'المصروفات العامة',
                    'category_type' => 'OPERATING_EXPENSE',
                    'entity_id'     => $record->id,
                ]);

                $inv_category = Category::create([
                    'name'          => ' حسابات المخزون',
                    'category_type' => 'INVENTORY',
                    'entity_id'     => $record->id,
                ]);

                Account::create([
                    'name'        => 'حساب الصندوق الرئيسي',
                    'category_id' => $cashAcc_category->id,
                    'account_type'=> 'BANK',
                    'currency_id' => $currency->id,
                    'entity_id'   => $record->id,
                ]);

                Account::create([
                    'name'        => 'حساب المبيعات',
                    'category_id' => $revenue_category->id,
                    'account_type'=> 'OPERATING_REVENUE',
                    'currency_id' => $currency->id,
                    'entity_id'   => $record->id,
                ]);

                Account::create([
                    'name'        => 'حساب  المشتريات',
                    'category_id' => $expense_category->id,
                    'account_type'=> 'OPERATING_EXPENSE',
                    'currency_id' => $currency->id,
                    'entity_id'   => $record->id,
                ]);

                Account::create([
                    'name'        => 'حساب  المخزون',
                    'category_id' => $inv_category->id,
                    'account_type'=> 'INVENTORY',
                    'currency_id' => $currency->id,
                    'entity_id'   => $record->id,
                ]);
            });
        });
    }
}
