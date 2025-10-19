<?php

namespace App\Http\Controllers\RechargeApi;

use App\BillService\BillPaymentService;
use App\Filament\Clusters\CustomerSWalletClstr\Pages\WalletSettings;
use App\Http\Controllers\Controller;
use App\Helpers\Accounting;
use App\Models\recharge\YemenNetOffers;
use App\Models\recharge\YM_bill_ballance_table;
use App\Models\wallet\Customer_mlti_wallet;
use App\Models\wallet\Wallet_transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class RechApiController extends Controller
{

    public function get_balance()
    {
        return view('recharge.pages.Ballance.BallanceOffers');
        // return view('pages.Ballance.BallanceOffers');
    }

    public $tst = '';
    public $amount;
    public $transid;
    public $mobile;
    public $token;
    public $hashPassword;
    public $is_loan;
    protected $domainName;
    protected $credentials;
    public $conf;

    public function get_userid($userid)
    {
        foreach ($this->credentials as $credential) {
            if ($credential['userid'] == $userid) {
                Session::put('userId', $credential['userid']);
                Session::put('username', $credential['username']);
                return redirect()->route('Ballance.view');
            }
        }
        return null; // Or handle the case where the user ID is not found
    }

    public function getCredentials($userid)
    {
        foreach ($this->credentials as $credential) {
            if ($credential['userid'] == $userid) {
                Session::put('userId', $credential['userid']);
                // Session::get('userId');
                return $credential;
            }
        }
        return null; // Or handle the case where the user ID is not found
    }

    public  function Yemengetoffer()
    {
        $rr = YemenNetOffers::all();
        return response()->json([
            'body' => $rr,
            'message' => 'Data created successfully'
        ], 201);

        // return ;
    }

    private function generateUniqueTransId()
    {
        $timestamp = now()->timestamp; // Get the current Unix timestamp
        $random = mt_rand(10000, 99999); // Add a larger random component
        return $timestamp . $random;
    }

    public function __construct()
    {
        $this->transid = $this->generateUniqueTransId();
        // $this->transid = mt_rand(100, 999);
        $this->domainName = config('api.domain_name');
        $this->credentials = config('api.credentials');
        Config::set('auth.providers.customer_wallet.model', 'App\Models\wallet\CustomerWallet');
    }

    public function generateToken($transid, $mobile, $userid)
    {
        $credentials = $this->getCredentials($userid);
        // $credentials = $this->getCredentials(Session::get('userId'));
        if ($credentials) {
            $username = $credentials['username'];
            $password = $credentials['password'];
            $hashPassword = md5($password);
            $token = md5($hashPassword . $transid . $username . $mobile);
            return $token; // Return the generated token
        }
        return null; // Handle the case where the user ID is not found
    }
    // Waleed1998gmail775 password chat Jpt
    // Method to generate required token.

    //*********************************************Api App********************************************//

    // فحص السلفة
    public  function query_solfa(Request $reqs)
    {
        $url = $this->domainName . '/yem?action=solfa&userid=' . $reqs->userId .
            '&mobile=' . $reqs->mobile .
            '&token=' .  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
            '&transid=' . $this->transid;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if ($response['resultCode'] == 0) {
            if ($response['status'] == 0) {
                $this->is_loan = 'N';
                Session::put('is_loan', $this->is_loan);
            } else {
                $this->is_loan = 'Y';
                Session::put('is_loan', $this->is_loan);
            }
            return response()->json([
                'success' => true,
                'message' => $responseBody['message'],
                'data' => $responseBody,
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => $responseBody,
            ], 401);
        }
    }

    public function testuser(Request $reqs)
    {
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->with('user')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => $wallet->user->account_id

        ], 200);
    }
    // شحن رصيد يمن موبايل
    public function bill_balanceapi(Request $reqs)
    {
        $this->transid = $this->generateUniqueTransId();
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();

        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        // return response()->json([
        //     'success' => true,
        //     'data' => $wallet->user->account_id,
        //     // 'meta' => $metadata,
        // ], 200);
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/yem?action=bill&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid . '&token=' .
                $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&amount=' . $reqs->amount;
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            // $price = $responseBody['price'];
            // Check if the response from the API was successful
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // If successful, create a new record in YM_bill_ballance_table
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد رصيد يمن موبايل',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                // Call additional processing if needed
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                $price = $responseBody['price'];
                $previousBalance = $wallet->balance;
                $wallet->balance -= $reqs->amount;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $reqs->amount,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد رصيد يمن موبايل', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                    // 'entitie_id' => auth()->user()->entity_id,
                ]);

                // $wallet->withdraw($price, $metadata);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'data' => $responseBody,
                    // 'meta' => $metadata,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'data' => 'kkkkk',
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    // تسديد باقات يمن موبايل
    public function offeryem(Request $reqs)
    {
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        // $userdata=CustomerWallet::where('id',)
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/offeryem?action=billoffer&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid . '&token=' .
                $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&offerkey=' . $reqs->offerid . '&method=Renew' . '&solfa=' . $reqs->solfa;
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات يمن موبايل',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                $price = $responseBody['price'];
                // $commission = ($responseBody['price']  * $this->Offer_Comm()) / 100;
                $price = $responseBody['price'];
                $previousBalance = $wallet->balance;
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد باقات يمن موبايل', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                Log::info('price is :', $price);

                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,

                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    public function Offer_Comm()
    {
        return app(WalletSettings::class)->Offer_Comm;
    }

    public function You_ballance_api(Request $reqs)
    {
        // Generate the URL for the external API request
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        // $userdata=CustomerWallet::where('id',)
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/mtn?action=bill&userid='  . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid . '&token=' .
                $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num . '&type=' . $reqs->type . '&israsid=1';
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            // Check if the response from the API was successful
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // If successful, create a new record in YM_bill_ballance_table
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد رصيد يو مفتوح',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->num,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                // Call additional processing if needed
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                $price = $responseBody['price'];
                // $commission = ($responseBody['price']  * $this->Offer_Comm()) / 100;
                $price = $responseBody['price'];
                $previousBalance = $wallet->balance;
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد رصيد يو مفتوح', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'data' => $responseBody,
                    'transid' => $this->transid,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    // توليد ال transId
    public function genTokenandTransId(Request $reqs)
    {
        return response()->json([
            'transid' => $this->transid,
            'token' =>  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId),
        ], 201);
    }

    // تسديد باقات  يو
    public function You_billOffer(Request $reqs)
    {
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        // $userdata=CustomerWallet::where('id',)
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/mtnoffer?&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' .  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num;
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات  يو',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                // $commission = ($responseBody['price']  * $this->Offer_Comm()) / 100;
                $price = $responseBody['price'];
                $previousBalance = $wallet->balance;
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد باقات يو ', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,
                    'transid' => $this->transid,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                    'transid' => $this->transid,
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }
    // شحن وحدات سبأفون حسب الطلب
    public function sab_ballance_api(Request $reqs)
    {
        // Generate the URL for the external API request
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        $amount = $reqs->num * 120;
        if ($wallet->balance >= $amount) {
            $url = $this->domainName . '/sabaunits?&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' .  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num;

            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            // Check if the response from the API was successful
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // If successful, create a new record in YM_bill_ballance_table
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'شحن وحدات سبأفون حسب الطلب ',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->num,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                // Call additional processing if needed
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Return JSON response for a successful operation
                // $user_deposit->withdraw($amountWithComm,$metadata);

                $price = $responseBody['price'];
                $previousBalance = $wallet->balance;
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد رصيد  سبأفون', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    // تسديد باقات  سبأفون
    public function sab_billOffer(Request $reqs)
    {
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        // $offer = OffersModel::where('offerId', $reqs->offerid)->get();
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/sabaoffer?&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' .  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num;

            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات  سبأفون شمال',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                // $commission = ($responseBody['price']  * $this->Offer_Comm()) / 100;
                $price = $responseBody['price'];
                $previousBalance = $wallet->balance;
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد باقات سبأفون', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                // $commission = ($responseBody['price']  * $this->Offer_Comm()) / 100;
                // $user->withdraw($commission);
                // Return JSON response f or a successful operation
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,

                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    //  شحن رصيد واي
    public function Why_ballance_api(Request $reqs)
    {
        // Generate the URL for the external API request
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/why?action=bill&userid=' .  $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&rasid=1' .
                '&num=' . $reqs->num;

            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            // Check if the response from the API was successful
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // If successful, create a new record in YM_bill_ballance_table
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'شحن رصيد واي ',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                // Call additional processing if needed
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                $price = $responseBody['price'];

                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد رصيد واي', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    // تسديد باقات  واي
    public function Why_billOffer(Request $reqs)
    {
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        if ($wallet->balance >= $reqs->price) {
            $url = $this->domainName . '/why?action=bill&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' .  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num .
                '&packageid=' . $reqs->packageid;

            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات  واي',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                $price = $responseBody['price'];

                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد باقات واي', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    // تسديد باقات عدن نت
    public function Aden_Net(Request $reqs)
    {
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        if ($wallet->balance >= $reqs->num) {
            $url = $this->domainName . '/adenet?action=bill&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num;
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات عدن نت',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->num,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                $price = $responseBody['price'];
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        // 'user_identifier' => [
                        'user_mobile' => $wallet->user->mobile,
                        'user_name' => $wallet->user->name,
                        'transaction_type' => 'bill_payment',
                        'transaction_description' => 'تسديد باقات عدن نت', // Keep a consistent base description
                        'operation_details' => $responseBody['resultDesc'], // Add specific operation details
                        'currency' => 'YER', // Assuming bill payments are in YER, make it dynamic if needed
                        'previous_balance' => (float) $wallet->balance,
                        'current_balance' => ($wallet->balance - $price),
                        'price' => $price,
                        'customer_mobile' => $reqs->mobile, // Add bill-specific details
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }
    // أستعلام يمن نت

    public function yemenNet_Asdl_query(Request $reqs)
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/post?action=query&userid=' . $reqs->userId .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' .
            $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
            // '&amount=' . $reqs->amount .
            '&type=' . $reqs->type;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {

            return response()->json([
                'success' => true,
                'message' => $responseBody['resultDesc'],
                'IsDone' => $responseBody['resultCode'],
                'data' => $responseBody,
            ], 200);
        } else {
            // If the response indicates a failure, return the failure message
            return response()->json([
                'success' => false,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                'isDone' => $responseBody['resultCode'],
            ], 400);
        }
        // } else {
        //     return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        // }
    }
    // تسديدرصيد يمن نت
    public function yemen_net_bills(Request $reqs)
    {
        $this->transid = $this->generateUniqueTransId();
        // $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/post?action=bill&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid . '&token=' .  $this->GenerateToken(
                    $this->transid,
                    $reqs->mobile,
                    $reqs->userId
                ) .
                '&amount=' . $reqs->amount .
                '&type=' . $reqs->type;
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات يمن نت',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                $price = $responseBody['price'];
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        'operation' => $responseBody['resultDesc'],
                        'description' => 'تسديد باقات يمن نت #  ' .
                            '  '  .  'من حساب العميل' . '    ' . $wallet->user->mobile,
                        "pre_ballance" => 'الرصيد السابق#'   . '    ' . $wallet->balance,
                        "current_balance" => 'الرصيد الحالي #' . '  ' . ($wallet->balance - $price),
                        "user_deposit" =>  'صاحب الحركة' . ' # ' .  '  ' .  $wallet->user->name,
                        "user_withdraw" =>  ' المستلم' . ' # ' .  '  ' .  $reqs->mobile,
                        'price' => $price,
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }

    //  4G أستعلام يمن
    public function yemen4G_query(Request $reqs)
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/yem4g?
            &mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken(
                $this->transid,
                $reqs->mobile,
                $reqs->userId
            ) .
            '&userid=' . $reqs->userId .
            '&action=query';
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {

            return response()->json([
                'success' => true,
                'message' => $responseBody['resultDesc'],
                'IsDone' => $responseBody['resultCode'],
                'data' => $responseBody,
            ], 200);
        } else {
            // If the response indicates a failure, return the failure message
            return response()->json([
                'success' => false,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                'isDone' => $responseBody['resultCode'],
            ], 400);
        }
        // } else {
        //     return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        // }
    }

    // 4G تسديد رصيد يمن
    public function yemen_4G_bills(Request $reqs)
    {
        $this->transid = $this->generateUniqueTransId();
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->first();
        // return response()->json(['message' => $wallet]);
        if (!$wallet) {
            return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
        }
        if ($wallet->balance >= $reqs->amount) {
            $url = $this->domainName . '/yem4g?
            &mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&userid=' . $reqs->userId .
                '&action=bill' .
                '&amount=' . $reqs->amount .
                '&type=' . $reqs->type;

            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات يمن 4G  ',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->amount,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                $price = $responseBody['price'];
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        'operation' => $responseBody['resultDesc'],
                        'description' => 'تسديد باقات يمن نت #  ' .
                            '  '  .  'من حساب العميل' . '    ' . $wallet->user->mobile,
                        "pre_ballance" => 'الرصيد السابق#'   . '    ' . $wallet->balance,
                        "current_balance" => 'الرصيد الحالي #' . '  ' . ($wallet->balance - $price),
                        "user_deposit" =>  'صاحب الحركة' . ' # ' .  '  ' .  $wallet->user->name,
                        "user_withdraw" =>  ' المستلم' . ' # ' .  '  ' .  $reqs->mobile,
                        'price' => $price,
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }
    //Gameing recharge
    // شحن الألعاب
    public function Gameing_recharge(Request $reqs)
    {
        $this->transid = mt_rand(100, 999);
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) {
                $query->where('currency_code', 'YER');
            })
            ->with('currency')
            ->firstOrFail();
        if ($wallet->balance >= $reqs->num) {
            $url = $this->domainName . '/adenet?action=gameswcards&userid=' . $reqs->userId .
                '&mobile=' . $reqs->mobile .
                '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
                '&num=' . $reqs->num;
            $response = Http::withoutVerifying()->post($url);
            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);
            if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
                // toastr()->success($response['resultDesc']);
                $resdata = YM_bill_ballance_table::create([
                    'userId' => $reqs->userId,
                    'Op_type' => 'تسديد باقات عدن نت',
                    'Op_resultCode' => $responseBody['resultCode'],
                    'Op_resultDesc' => $responseBody['resultDesc'],
                    'mobile' => $reqs->mobile,
                    'amount' => $reqs->num,
                    'Op_transid' => $responseBody['transid'],
                    'Op_ref_id' => $responseBody['ref_id'] ?? null,
                    'price' => $responseBody['price'] ?? null,
                    'Account_id' => $wallet->user->account_id
                ]);
                $resdata->save();
                // $helper = new Accounting();
                // $helper->InTranseferBallance($resdata->id);
                // Check if the user has sufficient balance before withdrawing
                $price = $responseBody['price'];
                $wallet->balance -= $price;
                $wallet->save();
                // Create transaction record
                $transaction = Wallet_transaction::create([
                    'payable_type' => Customer_mlti_wallet::class,
                    'payable_id' => $wallet->user->id,
                    'wallet_id' => $wallet->id,
                    'uuid' => (string) Str::uuid(),
                    'type' => 'withdraw',
                    'amount' => $price,
                    'confirmed' => true,
                    'meta' => [
                        'operation' => $responseBody['resultDesc'],
                        'description' => 'تسديد باقات عدن نت #  ' .
                            '  '  .  'من حساب العميل' . '    ' . $wallet->user->mobile,
                        "pre_ballance" => 'الرصيد السابق#'   . '    ' . $wallet->balance,
                        "current_balance" => 'الرصيد الحالي #' . '  ' . ($wallet->balance - $price),
                        "user_deposit" =>  'صاحب الحركة' . ' # ' .  '  ' .  $wallet->user->name,
                        "user_withdraw" =>  ' المستلم' . ' # ' .  '  ' .  $reqs->mobile,
                        'price' => $price,
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'message' => $responseBody['resultDesc'],
                    'IsDone' => $responseBody['resultCode'],
                    'data' => $responseBody,
                ], 200);
            } else {
                // If the response indicates a failure, return the failure message
                return response()->json([
                    'success' => false,
                    'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                    'isDone' => $responseBody['resultCode'],
                ], 400);
            }
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }
    // End Api
}
