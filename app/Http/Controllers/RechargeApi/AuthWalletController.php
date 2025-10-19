<?php

namespace App\Http\Controllers\RechargeApi;

use App\Helpers\Accounting;
use App\Http\Controllers\APi\BaseController as BaseController;
use App\Settings\walletSettings as SettingsWalletSettings;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\wallet\CustomerWallet;
use App\Models\OffersModel;
use App\Models\recharge\Credential;
use App\Models\wallet\WalletMultiCurrency;
use App\Models\wallet\YemenNetOffers;
use App\Settings\CommWalletSetting;
use Bavix\Wallet\Models\Wallet;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\JWT;



class AuthWalletController extends Controller
{

    public function __construct()
    {
        Config::set('auth.providers.customer_wallet.model', 'App\Models\wallet\CustomerWallet');
    }

    public function testEntity()
    {
        return response()->json([
            'message' => 'Data created successfully',
            // 'data' => $user,
            // 'access_token' => $token,
        ], 201);
    }

   
    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }

    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }
        return response()->json($response, $code);
    }

    public function Rigister(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required',
            'mobile' => 'required|string|max:20|unique:customer_wallet,mobile',
            'address' => 'required|string',
            'active' => 'nullable|boolean',
            'entity_id' => 'integer',
            'account_id' => 'integer',
            // 'description' => 'nullable|string',
            // 'type' => 'nullable|string',
            'user_area' => 'required',
        ]);
        // try {
        // Check if a customer with the same mobile number already exists
        $existingUser = CustomerWallet::where('mobile', $validatedData['mobile'])->first();
        if ($existingUser) {
            // If customer already exists, return a failure response
            return response()->json(['message' => 'Customer already exists'], 409);
        }
        $validatedData['entity_id'] = 1;
        $validatedData['account_id'] = 1;
        // $validatedData['active'] = 0;
        // Create a new record in the database
        $user = CustomerWallet::create($validatedData);

        $success['user'] =  $user;
        // Check if the record was created successfully
        if ($user) {
            return $this->sendResponse($success, 'User register successfully.');
        } else {
            // Return a failure response if the record creation failed
            return response()->json(['message' => 'Failed to create data'], 500);
        }
        // Create a new record in your database
    }

    public function getcitys()
    {
        $data = City::all();
        if ($data) {
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'city  get success  '
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'city not found  '
            ]);
        }
    }




    



public function myWhatsContacts(\Illuminate\Http\Request $request)
{
    $user = auth('api')->user();
    if (!$user) return response()->json(['message' => 'Unauthorized'], 401);

    $type = (int) $request->query('transfer_type', 1);

    $entityId = (int) $request->query('entity_id', $user->entity_id);

    $rows = \Illuminate\Support\Facades\DB::table('contacts')
        ->select('id','name','mobile','account_id','currency','target','transfer_type','active','created_at')
        ->where('entity_id', $entityId)
        ->where('transfer_type', $type)
        ->orderBy('name')
        ->get();

    return response()->json([
        'success'       => true,
        'entity_id'     => $entityId,
        'transfer_type' => $type,
        'count'         => $rows->count(),
        'contacts'      => $rows,
    ], 200);
}


    public function logins(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string'
        ]);
        // Find the user by mobile number
        $user = CustomerWallet::where('mobile', $request->mobile)->first();

        // Check if the user exists
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        Config::set('auth.providers.customer_wallet.model', 'App\Models\wallet\CustomerWallet');
        // $token = auth()->Auth::attempt(['email' => $email, 'password' => $password])($user);
        if (!$token = Auth::guard('api')->attempt(['mobile' => $request->mobile, 'password' =>
        $request->password])) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $credentials = Credential::where('user_type', $user->user_area)->first();

        if ($credentials['user_type'] == $user->user_area) {
            // dd($credentials['userid']);
            $success = $this->respondWithToken($token);
            return response()->json([
                'success' => true,
                'token' => $success,
                'message' => 'User login successfully',
                'data' => $user,
                'userId' => $credentials->userid
            ]);
        }
        // if ($user->active == 1) {
        // }
        // public function ($error, $errorMessages = [], $code = 404)

        return response()->json([
            'error' => 'account user not active',
            'message' => 'حساب العميل غير مفعل يرجى التواصل مع الشركة لتفعيل الحساب ',
        ], 401);
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Successfully logged out'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed'
            ], 500);
        }
    }

    public function logout2(Request $request)
    {
        // Revoke the token that was used to authenticate the current request
        // $request->user()->currentAccessToken()->delete();
        // $usid = auth('api')->user();
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'Successfully logged out'
        ], 200);
    }

    public function Offer_Comm()
    {
        return app(SettingsWalletSettings::class)->Offer_Comm;
    }

    public function testbillOffer(Request $reqs)
    {
        $usid = auth('api')->user();
        $user = CustomerWallet::with('wallet')->find($usid->id);
        // $offer = OffersModel::where('offerId', $reqs->offerid)->get();
        $reqs->validate([
            'amount' => 'required|numeric',
            'mobile' => 'required|numeric'
        ]);
        if ($user->balance >= $reqs->amount) {

            $commission = ($reqs->amount * $this->Offer_Comm()) / 100;
            $metadata = [
                'description' => '  عموله الأيداع المضافه لكم  #  ' .
                    $commission . '  '  .  'من حساب العميل' . '    ' . $user->mobile,
                "pre_ballance" => 'الرصيد السابق#'   . '    ' . $user->balance,
                "current_balance" => 'الرصيد الحالي #' . '    ' . $user->balance - $commission,
                "user_deposit" =>  'صاحب الحركة' . ' # ' .  '  ' .  $user->name,
                "user_withdraw" =>  ' المستلم' . ' # ' .  '  ' .  $reqs->mobile,
                'price' => $reqs->amount,
            ];
            $user->withdraw($reqs->amount);
            $user->withdraw($commission);
            // Return JSON response f or a successful operation
            return response()->json([
                'success' => true,
                'message' => 'تبتبت',
                'data' => $metadata,

            ], 200);
        } else {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }
    }
    public function getUserDetailes(Request $reqs)
    {
        // $usid = auth('api')->user();
        // $user_deposit = CustomerWallet::with('wallet')->find($usid->id);
        $reqs->validate([
            'mobile' => 'required|numeric'
        ]);
        $user_info = CustomerWallet::where('mobile', $reqs->mobile)->first();
        if (!$user_info) {
            return response()->json(['message' => 'User not found'], 404);
        } else {
            return response()->json([
                'success' => true,
                'UserInfo' => $user_info,
            ], 200);
        }
    }

    public function testwallet(Request $reqs)
    {
        $usid = auth('api')->user();
        $reqs->validate([
            'amount' => 'required|numeric'
        ]);
        // $currency_id = DB::table('ifrs_currencies')->where('id',$reqs->id)->();
        $currency_id = DB::table('ifrs_currencies')->where('id', $reqs->id)->get();

        $user_deposit = CustomerWallet::with('wallet')->find($usid->id);
        // $user_withdraw = CustomerWallet::where('mobile', $reqs->mobile)->first();

        $data = json_decode($currency_id, true);

        // Access and print the 'name' field
        if (!empty($data['data'])) {
            foreach ($data['data'] as $item) {
                return response()->json([
                    'data' => $item['name'],
                    // 'message' => 'Amount successfully withdrawn '
                    //     . $reqs->amount  . 'to'
                ]);
                // echo "Name: " . $item['name'] . "\n";
            }
        }
  
        else {
            return response()->json([
                'message' => 'no data found',
                // 'message' => 'Amount successfully withdrawn '
                //     . $reqs->amount  . 'to'
            ]);
        }

    }

    public function checkUserIfExist(Request $reqs)
    {
        $usid = auth('api')->user();
        $user_deposit  = CustomerWallet::with('wallet')->find($usid->id);
        $user_withdraw = CustomerWallet::where('mobile', $reqs->mobile)->first();
        if (!$user_withdraw) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }


 
    public function profile()
    {
        $usid = auth('api')->user();
        $user = CustomerWallet::find($usid->id); // Assuming wallet is a relationship
        // $wallet = Wallet::find($user->holder->id); // Assuming wallet is a relationship
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json([
            'user' => $user,
            // 'wallet_balance' => $user->balance // Fetch wallet balance directly
        ]);
        // return $this->sendResponse($success, 'Refresh token return successfully.');
    }

    protected function respondWithToken($token)
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            // 'expires_in' => auth()->factory()->getTTL() * 60
        ];
    }
    public function login(Request $request)
    {
        // $credentials = $request->only('mobile');
        $credentials = $request->only('mobile', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json(['access_token' => $token]);
    }

    public function user_login(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string'
        ]);

        // Find the user by mobile number
        $user = CustomerWallet::where('mobile', $request->mobile)->first();

        // Check if the user exists
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        // $token2 = $user->createToken('ProviderAuthApp')->accessToken;
        // Generate JWT token for the user
        $token = JWTAuth::fromUser($user);

        // Return the response with token and user data
        return response()->json([
            'message' => 'Login successful',
            'data' => $user,
            'access_token' => $token,
            // 'access_token2' => $token2
        ], 200);
    }


}
