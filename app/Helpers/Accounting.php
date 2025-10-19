<?php

namespace App\Helpers;

use App\Models\InTransfer;
use App\Models\OutTransfer;
use App\Models\SellBuyCurrency;
use App\Models\Accounts\Account;
use App\Models\Accounts\JournalEntry;
// use App\models\LineItem;
use App\Models\recharge\YM_bill_ballance_table;
//use IFRS\Models\LineItem;
use IFRS\models\LineItem;
use Carbon\Carbon;
use App\Settings\AccountSetting;
use App\Settings\RechargeSettings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Accounting
{
    public function AccountNorthBill()
    {
        return app(RechargeSettings::class)->Account_North;
    }
    public function AccountsouthBill()
    {
        return app(RechargeSettings::class)->Account_South;
    }

    protected function transferAccount()
    {
        return app(AccountSetting::class)->transfer;
    }
    protected function sellBuyAccount()
    {
        return app(AccountSetting::class)->sell_buy;
    }

    protected function commAccount()
    {
        return app(AccountSetting::class)->comm_account;
    }

    public function targetAccountCat()
    {
        return app(AccountSetting::class)->targetAcc_category;
    }


    public function customerAccountCat()
    {
        return app(AccountSetting::class)->customerAcc_category;
    }
    public function cashAccountCat()
    {
        return app(AccountSetting::class)->cashAcc_category;
    }

    public function InTransferJournal($transfer_id)
    {
        $transfer = InTransfer::where('id', $transfer_id)->first();
        //  dd($transfer,$this->transferAccount());
        $journalEntry = JournalEntry::create([
            'account_id' => $this->transferAccount(),
            'date' => Carbon::now(),
            'narration' => "قيد حوالة # " . $transfer->express,
            // 'reference'=>trans("mada.operation.inTransfer.".$transfer->transfer_type)."#".$transfer->express,
            //   'credited' => false, // main account shouold be debited
            // 'main_account_amount' => $transfer->amount,
            'doc_type' => $transfer->transfer_type == 3 ? 2 : 1,
            'currency_id' => $transfer->currency_id,
        ]);

        $journalEntry->addJournalItem(
            LineItem::create([
                'account_id' => $transfer->account_id,
                'narration' => "قيد حوالة # " . $transfer->express,
                'amount' =>  $transfer->amount,

                //   'credited' => true
            ])
        );
        $CommjournalEntry = JournalEntry::create([
            'account_id' => $this->commAccount(),
            'narration' => "خدمات تحويل حواله #" . $transfer->express,
            'reference' => " خدمات تحويل",
            'doc_type' => $transfer->transfer_type == 3 ? 2 : 1,
            'currency_id' => $transfer->com_currency_id,
        ]);
        $CommjournalEntry->addJournalItem(
            LineItem::create([
                'account_id' => $transfer->account_id,
                'narration' => "خدمات تحويل حواله #" . $transfer->express,
                'amount' =>  $transfer->com,
                //   'credited' => true
            ])
        );
        $CommjournalEntry->post();
        $journalEntry->post();
        $transfer->transaction_id = $journalEntry->id;
        $transfer->doc_status = 1;
        $transfer->save();
        return $journalEntry->id;
    }

    public function InTranseferBallance($transfer_id)
    {
        Log::info('transfer ID up:' . $transfer_id);
        $transfer = DB::table('_operation_bill_ballanc')->where('id', $transfer_id)->first();
        // dd($transfer);
        Log::info('transfer ID:' . $transfer->id . 'user ID:' .
            $transfer->userId . " Account id :" . $transfer->Account_id);
        if ($transfer->userId == 1) {
            $journalEntry = JournalEntry::create([
                'account_id' => $this->AccountsouthBill(),
                // 'account_id' => $this->South_Account_Ballance,
                // 'account_id' => 1,
                'date' => $transfer->created_at,
                'narration' => "قيد شحن رصيد شمال # " . $transfer->Op_type,
                'reference' => trans("mada.operation.inTransfer." . $transfer->Op_ref_id),
                'credited' => false,
                'currency_id' => Auth::user()->entity->currency_id,
                // 'currency_id' =>Auth::user()->entity->currency_id,
            ]);
        } else {
            $journalEntry = JournalEntry::create([
                // (Session::has('userId')) {
                // 'account_id' => 2,
                'account_id' =>  $this->AccountNorthBill(),
                // $this->North_Account_Ballance,
                // 'date' => $transfer->created_at,
                'credited' => false,
                'narration' => "قيد شحن رصيد جنوب# " . $transfer->Op_type,
                'reference' => trans("mada.operation.inTransfer." . $transfer->Op_ref_id),
                'currency_id' => Auth::user()->entity->currency_id,
                // 'currency_id' => 1,
                // 'currency_id' =>$this->currencyAccountBill(),
            ]);
        }
        // الحساب المدين
        $journalEntry->addJournalItem(
            // $journalEntry->addLineItem(
            LineItem::create([
                'account_id' => $transfer->Account_id,
                'narration' => "شحن رصيد  لعميل#" . $transfer->mobile,
                'amount' =>  $transfer->price,
            ])
        );
        $journalEntry->post();
        return $journalEntry->id;
    }

    public function OutTransferJournal($transfer_id)
    {
        $transfer = OutTransfer::where('id', $transfer_id)->first();
        $journalEntry = JournalEntry::create([
            'account_id' => $this->transferAccount(),
            'date' => Carbon::now(),
            'narration' => "قيد دفع حوالة رقم " . $transfer->InTransfer->express,
            'credited' => false, // main account shouold be debited
            // 'reference'=>trans("mada.operation.outTransfer.".$transfer->payment_type),

            // 'main_account_amount' => $transfer->amount,
            'doc_type' => $transfer->payment_type == 3 ? 4 : 3,
            'currency_id' => $transfer->currency_id,
        ]);

        $journalEntry->addJournalItem(
            LineItem::create([
                'account_id' => $transfer->account_id,
                'description' => "قيد صرف حوالة رقم " . $transfer->InTransfer->express,
                'amount' =>  $transfer->amount,
                //   'credited' => true
            ])
        );
        $CommjournalEntry = JournalEntry::create([
            'account_id' => $this->commAccount(),
            'narration' => "خدمات تحويل صرف حواله رقم" . $transfer->InTransfer->express,
            'reference' => "خدمات تحويل",
            'doc_type' => $transfer->payment_type == 3 ? 4 : 3,
            'currency_id' => $transfer->com_currency_id,
        ]);
        $CommjournalEntry->addJournalItem(
            LineItem::create([
                'account_id' => $transfer->account_id,
                'description' => "خدمات تحويل صرف حواله رقم" . $transfer->InTransfer->express,
                'amount' =>  $transfer->com,
                //   'credited' => true
            ])
        );
        $CommjournalEntry->post();
        $journalEntry->post();
        $transfer->transaction_id = $journalEntry->id;
        $transfer->doc_status = 1;
        $transfer->save();
        return $journalEntry->id;
    }


    public function SellBuyJournal($transfer_id)
    {

        $sellbuy = SellBuyCurrency::where('id', $transfer_id)->first();


        //  $CurrentRate = ExchangeRate::where('currency_id',$sellbuy->currency_id)->latest()->first();
        $journalEntry = JournalEntry::create([
            'account_id' => $this->sellBuyAccount(),
            'date' => Carbon::now(),
            'narration' => $sellbuy->currency->currency_code,
            //   'reference'=>trans("mada.operation.sellBuy.". $sellbuy->operation_type),
            'doc_type' => $sellbuy->operation_type == 1 ? 5 : 6,

            'credited' => $sellbuy->operation_type == 1 ? false : true, // main account shouold be debited
            // 'main_account_amount' => $transfer->amount,
            'currency_id' => $sellbuy->currency_id,
        ]);

        $journalEntry->addJournalItem(
            LineItem::create([
                'account_id' => $sellbuy->account_id,
                'description' => " بيع وشراء عملات   " . $sellbuy->currency->currency_code,
                'amount' =>  $sellbuy->amount,
                //   'credited' => true
            ])
        );
        $CostjournalEntry = JournalEntry::create([
            'account_id' => $this->sellBuyAccount(),
            'date' => Carbon::now(),
            'doc_type' => $sellbuy->operation_type == 1 ? 5 : 6,

            'narration' => "  المبلغ المقابل لبيع وشراء   " . $sellbuy->currency->currency_code,
            'credited' => $sellbuy->operation_type == 1 ? true : false, // main account shouold be debited
            // 'main_account_amount' => $transfer->amount,
            'reference' => "مقابل بيع شراء عملات",

            'currency_id' => $sellbuy->cost_currency_id,
        ]);
        $CostjournalEntry->addJournalItem(
            LineItem::create([
                'account_id' => $sellbuy->account_id,
                'description' => "  المبلغ المقابل لبيع وشراء رقم  " . $sellbuy->currency->currency_code,
                'amount' =>  $sellbuy->amount * $sellbuy->exchange_rate,
                //   'credited' => true
            ])
        );
        $CostjournalEntry->post();
        $journalEntry->post();
        $sellbuy->transaction_id = $journalEntry->id;
        $sellbuy->doc_status = 1;
        $sellbuy->save();
        return $journalEntry->id;
    }
}
