<?php

namespace App\BillService;

use App\Helpers\Accounting;
use App\Models\Comm_wallets;
use App\Models\recharge\YM_bill_ballance_table;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class BillPaymentService
{
    // public function processPaymentApi($url)
    public function processPaymentApi($url, $userId, $mobile, $amount, $accountId, $opType)
    {
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
            // If successful, create a new record in YM_bill_ballance_table
            $resdata =
                YM_bill_ballance_table::create([
                    'userId' => $userId,
                    'Op_type' => $opType,
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $mobile,
                    'amount' => $amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $accountId,
                ]);

            // Call additional processing if needed
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            // Return JSON response for a successful operation
            // $comAmount = Comm_wallets::where('min_amount', '<=', $amount)
            //         ->where('max_amount', '>=', $amount)
            //         ->value('com_amount');
            //         // Check if the user has sufficient balance before withdrawing
            //             $user->withdraw($comAmount);
            //             $user->withdraw($reqs->amount);
            return response()->json([
                'data' => $responseBody,
                'success' => true,
                'message' => $responseBody['resultDesc'],
                // 'data' => $resdata
            ]);
        } else {
            // If the response indicates a failure, return the failure message
            return response()->json([
                'success' => false,
                'data' => $responseBody,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
            ], $statusCode);
        }
    }
    
    public function processPayment($url, $mobile, $accountId, $opType)
    {
        // Send API Request
        $response = Http::withoutVerifying()->post($url);
        $responseBody = json_decode($response->getBody(), true);
        // Check if API returned a successful result
        if ($responseBody['resultCode'] == 0) {
            // Flash success message
            session()->flash('success', $responseBody['resultDesc'] . ' بمبلغ ريال' . $responseBody['price']);
            // Store the result in the database
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                // 'Op_type' => 'تسديد رصيد يمن موبايل',
                'Op_type' => $opType,
                'Op_resultCode' => $responseBody['resultCode'],
                'Op_resultDesc' => $responseBody['resultDesc'],
                'mobile' => $mobile,
                'Op_transid' => $responseBody['transid'],
                'Op_ref_id' => $responseBody['ref_id'],
                'price' => $responseBody['price'],
                'Account_id' => $accountId,
            ]);
            //  dd($resdata);
            // Call the helper method for balance transfer
            Log::info('resdata ID:' . $resdata->id . 'resdata user  ID:' .
                $resdata->userId . "resdata Account id :" . $resdata->Account_id);
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            return $resdata;
        } else {
            // Flash a warning message
            session()->flash('warning', $responseBody['resultDesc']);
            return null;
        }
    }
}
