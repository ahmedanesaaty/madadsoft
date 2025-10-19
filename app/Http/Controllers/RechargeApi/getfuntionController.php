<?php

namespace App\Http\Controllers\RechargeApi;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\recharge\Aden_net;
use App\Models\wallet\CustomerWallet;
use App\Models\recharge\OffersModel;
use App\Models\recharge\SabaphoneModel;
use App\Models\WalletMultiCurrency;
use App\Models\recharge\WhyOffers;
use App\Models\recharge\YemenNetOffers;
use App\Models\recharge\YouOffers;
use App\Models\wallet\Customer_mlti_wallet;
use Bavix\Wallet\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class getfuntionController extends Controller
{
    public  function YMOffers()
    {
        $user = OffersModel::all();
        return response()->json([
            'message' => 'Data created successfully',
            'data' => $user,
            // 'dept2' => $dept,
            // 'access_token' => $token,
        ], 201);
    }

    public  function YouOffers()
    {
        $user = YouOffers::all();
        return response()->json([
            // 'message' => 'Data created successfully',
            'data' => $user,
            // 'dept2' => $dept,
            // 'access_token' => $token,
        ], 201);
    }

    public  function Aden_Net()
    {
        $data = Aden_net::all();
        return response()->json([
            // 'message' => 'Data created successfully',
            'data' => $data,
            // 'dept2' => $dept,
            // 'access_token' => $token,
        ], 201);
    }

    // Yemen Net
    public function YMNetOffers($type)
    {
        // $query = YemenNetOffers::query();
        if ($type === 'M') {
            $data = YemenNetOffers::where('offer_line_type', 'LIKE', '%M')->get();
            // $query->where('offer_line_type', 'LIKE', '%M');
        } else {
            $data = YemenNetOffers::where('offer_line_type', '4G')->get();
        }
        // $data = $query->get();
        return response()->json([
            'data' => $data,
        ], 201);
    }

    public  function SabOffers($parameter)
    {
        if ($parameter == 1) {
            $user = SabaphoneModel::where('area', 'South')->get();
        } else {
            $user = SabaphoneModel::where('area', 'North')->get();
        }
        return response()->json([
            // 'message' => 'Data created successfully',
            'data' => $user,
            // 'dept2' => $dept,
            // 'access_token' => $token,
        ], 201);
    }

    public  function getCurrency()
    {
        $user = DB::table('ifrs_currencies')->get();
        return response()->json([
            // 'message' => 'Data created successfully',
            'data' => $user,
            // 'dept2' => $dept,
            // 'access_token' => $token,
        ], 201);
    }

    public  function WhyOffers()
    {
        $user = WhyOffers::all();
        return response()->json([
            // 'message' => 'Data created successfully',
            'data' => $user,
            // 'dept2' => $dept,
            // 'access_token' => $token,
        ], 201);
    }

    public function getuserWallets()
    {
        $usid = auth('api')->user();
        $user = CustomerWallet::with('wallet')->find($usid->id);
        $userWallet = DB::table('wallet_mult_currency')
            ->join('ifrs_currencies', 'wallet_mult_currency.currency_id', '=', 'ifrs_currencies.id')
            ->join('wallets', 'wallet_mult_currency.wallet_id', '=', 'wallets.id')
            ->where('wallets.holder_id', $user->id)
            ->select('wallet_mult_currency.*', 'ifrs_currencies.currency_code')
            ->get();
        if ($userWallet) {
            return response()->json([
                'data' => $userWallet,
                // 'ccode' => $ccode,
            ], 200);
        } else {
            return response()->json([
                'message' => 'not found any users',
            ], 401);
        }
    }
    public function getWallets(Request $request)
    {
        $usid = auth('api')->user();
        $user = CustomerWallet::find($usid->user_id);
        $user = $request->user()->load([
            'wallets' => function ($query) {
                $query->with('currency');
            }
        ]);
        return response()->json([
            // 'user' => [
            // 'id' => $user->id,
            // 'name' => $user->name,
            // // 'email' => $user->email,
            // 'phone' => $user->mobile,
            // 'whatsapp' => $user->whatsapp,
            // 'language' => $user->language,
            'wallets' => $user->wallets->map(function ($wallet) {
                return [
                    'id' => $wallet->id,
                    // 'wallet_id' => $wallet->wallet_id,
                    'currency' => [
                        'code' => $wallet->currency->currency_code,
                        'symbol' => $wallet->currency->symbol,
                        'name' => $wallet->currency->name
                    ],
                    'balance' => $wallet->balance,
                    'formatted_balance' => $wallet->formatted_balance,
                    'created_at' => $wallet->created_at
                ];
            })
            // ]
        ]);
    }

    // public function getUserWallet()
    // {
    //     $usid = auth('api')->user();
    //     $user = CustomerWallet::with('wallet')->find($usid->id);
    //     // $userwallet = Wallet::with('currencies')->where('holder_id',$user->id)->get();
    //     // $wallets = WalletMultiCurrency::with('currency')->get();
    //     $userwallet = Wallet::where('holder_id', $user->id)
    //         ->with('currencies')
    //         ->get()
    //         ->pluck('currencies')
    //         // ->map(function ($wallet) {
    //         //     return [
    //         //         'wallet_id' => $wallet->id,
    //         //         'balance' => $wallet->balance,
    //         //         'currency_code' => $wallet->currency->currency_code,
    //         //         'currency_name' => $wallet->currency->name,
    //         //     ];
    //         // })
    //         ->flatten();
    //     // $currencys = Currency::where('id',$userwallet->currency_id)->get();
    //     // foreach ($currencys as $currency) {
    //     //     $currencyCode = $currency->currency_code;
    //     //     // Use the $currencyCode as needed
    //     // }
    //     return response()->json($userwallet);

    //     // $data = Wallet::with('currency')
    //     // ->where('wallet_id', 5) // Filter by wallet ID if needed
    //     // ->get()
    //     // ->map(function ($wallet) {
    //     //     return [
    //     //         'wallet_id' => $wallet->id,
    //     //         'balance' => $wallet->balance,
    //     //         'currency_code' => $wallet->currency->currency_code,
    //     //         'currency_name' => $wallet->currency->name,
    //     //     ];
    //     // });

    //     // $ccode=Currency::where('id',$userwallet->currency_id)->get();
    //     //$history = DB::table('transactions')->where('payable_id', $user->id)->orderby('created_at','desc')->get();
    //     if ($userwallet) {
    //         return response()->json([
    //             'data' => $userwallet,
    //             // 'ccode' => $ccode,
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'message' => 'not found any users',
    //         ], 401);
    //     }
    // }

    public function getWallethoistory()
    {
        $usid = auth('api')->user();
        // $user = CustomerWallet::find($usid->id);
        $user = Customer_mlti_wallet::find($usid->id);
        // $user = Customer_mlti_wallet::where('user_id',$usid->id);
        $history = DB::table('wallet_transaction')->where('payable_id', $user->id)
            ->orderby('created_at', 'desc')->get();
        if (!$history) {
            return response()->json([
                'data' => $history,
                // 'dept2' => $dept,
                // 'access_token' => $token,
            ], 200);
        } else {
            return response()->json([
                // 'message' => 'Data created successfully',
                'data' => $history,
                // 'dept2' => $dept,
                // 'access_token' => $token,
            ], 200);
        }
    }
}
