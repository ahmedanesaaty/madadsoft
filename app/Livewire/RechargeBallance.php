<?php

namespace App\Livewire;

use App\BillService\BillPaymentService;
use App\Helpers\Accounting;
use App\Models\Currency;
use App\Models\recharge\Credential;
use App\Models\recharge\OffersModel;
use App\Models\recharge\YMCatogray;
use App\Models\recharge\YouOffers;
use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use phpDocumentor\Reflection\Types\This;

class RechargeBallance extends Component
{
    public $tst = '';
    public $selectedPackage; // To store the selected package as a JSON string
    public $quantity;
    public $unified_code;
    public  $amount, $transid, $mobile,  $token,   $hashPassword,   $is_loan,  $domainName;
    public  $credentials;
    public $userid, $accountId, $accounts, $opType,  $id,  $num,  $offerId,
        $queryofferdata, $type;
    public $responseData, $user_type;
    public $view = 'solfa';
    public $div = '';
    public $PaymentService; // Initialize the view variable YMobile
    // public bool $showForm = false;
    public $inputNumber = '';
    // public  $showDiv = false;

    public function showError()
    {
        session()->flash('warning', 'ألخدمة غير متاحة');
    }

    public function mount()
    {
        $this->domainName = config('api.domain_name');
        // $this->credentials =  config('api.credentials');
        // $this->credentials =  DB::table('credentials')->first();
        $this->transid = mt_rand(100, 999);
        // $this->accountId = Session::get('selectedAccountId');
        // $this->userid =
        // session()->get('selected_account_id');
        // dd($this->userid);
        // $this->get_userid($this->userid);
        // dd($this->userid);
        $this->user_type = Session::get('user_type');
        $this->userid = Session::get('userId');
        Log::info('transferyyyyy ID:' . $this->userid);
        // dd($this->userid);
        $this->accounts = DB::table('ifrs_accounts')->get();
        $this->mobile = session('mobile', '');
        // $this->showForm = false;
        //
    }

    // public function get_userid($userid)
    // {
    //     foreach ($this->credentials as $credential) {
    //         if ($credential['userid'] == $userid) {
    //             Session::put('userId', $credential['userid']);
    //             Session::put('username', $credential['username']);
    //         }
    //     }
    //     // $this->showForm = true;
    //     return null; // Handle the case where the user ID is not found
    // }

    public function getCredentials($user_type)
    {
        $credentials = Credential::where('user_type', $user_type)->first();
        // dd($credentials);
        // foreach ($this->credentials as $credential) {
        if ($credentials['user_type'] == $user_type) {
            // dd($credentials['userid']);
            Session::put('userId', $credentials['userid']);
            return $credentials;
        }
        // }
        return null; // Handle the case where the user ID is not found
    }

    // public function getCredentials($user_type)
    // {
    //     $redisKey = 'credentials:' . $user_type;
    //     $credentials = Redis::get($redisKey);

    //     if ($credentials) {
    //         $credentials = json_decode($credentials, true);
    //         if (isset($credentials['user_type']) && $credentials['user_type'] == $user_type) {
    //             Session::put('userId', $credentials['userid']);
    //             return $credentials;
    //         }
    //     }

    //     // Credentials not found in Redis, fetch from the database
    //     $credentials = Credential::where('user_type', $user_type)->first();

    //     if ($credentials) {
    //         $credentialsArray = $credentials->toArray();
    //         if ($credentialsArray['user_type'] == $user_type) {
    //             Session::put('userId', $credentialsArray['userid']);
    //             // Store the credentials in Redis for future use (e.g., for 1 hour)
    //             Redis::setex($redisKey, 3600, json_encode($credentialsArray));
    //             return $credentialsArray;
    //         }
    //     }

    //     return null; // Handle the case where the user type is not found
    // }

    public function Yemengetoffer()
    {
        $tt = Auth::user()->entity->currency_id;
        dd($tt);
        // return YM_bill_ballance_table::all();
    }

    private function generateUniqueTransId()
    {
        $timestamp = now()->timestamp; // Get the current Unix timestamp
        $random = mt_rand(10000, 99999); // Add a larger random component
        return $timestamp . $random;
    }

    public function generateToken($transid, $mobile)
    {
        $credentials = $this->getCredentials(Session::get('user_type'));
        if ($credentials) {
            $username = $credentials['username'];
            $password = $credentials['password'];
            // dd($username);
            $hashPassword = md5($password);
            return md5($hashPassword . $transid . $username . $mobile);
        }
        return null; // Handle the case where the user ID is not found
    }

    public function query_balance()
    {
        $this->transid = $this->generateUniqueTransId();
        // $this->transid = mt_rand(100, 999);
        if ($this->mobile != null) {

            // dd($this->mobile);
            $url = $this->domainName . '/yem?action=query&userid=' . Session::get('userId') .
                '&mobile=' . $this->mobile .
                '&transid=' . $this->transid . '&token=' . $this->generateToken($this->transid, $this->mobile);
            // dd($url);
            $response = Http::withoutVerifying()->post($url);
            $responseBody = json_decode($response->getBody(), true);
            if ($responseBody['resultCode'] == 0) {
                // dd($responseBody);
                session()->flash('success', 'رصيدك ' . $responseBody['balance']);
            } else {
                session()->flash('warning', $responseBody['resultDesc']);
                // return redirect()->route('Ballance.view');
            }
        } else {
            session()->flash('warning', 'تأكد من رقم هاتف العميل');
        }
    }

    public function query_solfa()
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        Session::put('mobile', $this->mobile);
        $url = $this->domainName . '/yem?action=solfa&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&token=' . $this->generateToken($this->transid, $this->mobile) .
            '&transid=' . $this->transid;
        // dd($url);
        $response = Http::withoutVerifying()->post($url);
        $responseBody = json_decode($response->getBody(), true);
        // dd($responseBody);
        if ($response['resultCode'] == 0) {
            if ($response['status'] == 0) {

                $this->is_loan = 'N';
                Session::put('is_loan', $this->is_loan);
            } else {
                $this->is_loan = 'Y';
                Session::put('is_loan', $this->is_loan);
            }
            session()->flash('success',  $responseBody['message']);
        } else {
            session()->flash('warning', $responseBody['resultDesc']);
        }
        $this->responseData = $responseBody;
        // dd($this->responseData);
    }

    public function bill_balance()
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        if ($this->mobile != null && $this->accountId != null) {
            $url = $this->domainName . '/yem?action=bill&userid=' . Session::get('userId') .
                '&mobile=' . $this->mobile .
                '&transid=' . $this->transid . '&token=' . $this->generateToken($this->transid, $this->mobile) .
                '&amount=' . $this->amount;
            // dd($url);
            $Payments = new BillPaymentService();
            $Payments->processPayment(
                $url,
                $this->mobile,
                $this->accountId,
                'تسديد رصيد يمن موبايل'
            );
        } else {
            session()->flash('warning', 'أختر حساب العميل أو تأكد من رقم هاتفة');
        }
    }

    // Function to charge with categories
    public function chargeWithCategory()
    {
        $this->transid = $this->generateUniqueTransId();
        if ($this->mobile != null && $this->accountId != null) {
            $url = $this->domainName . '/yem?action=bill&userid=' . Session::get('userId') .
                '&mobile=' . $this->mobile . '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $this->mobile) . '&amount=' . $this->amount;
            // dd($url);
            $Payments = new BillPaymentService();
            $Payments->processPayment(
                $url,
                $this->mobile,
                $this->accountId,
                ' شحن فئات يمن موبايل'
            );
        } else {
            session()->flash('warning', 'أختر حساب العميل أو تأكد من رقم هاتفة');
        }
    }

    // Function to renew offer
    public function renewOffer()
    {
        $this->transid = $this->generateUniqueTransId();
        if ($this->mobile != null && $this->accountId != null) {
            // dd('mobile' . $this->mobile . 'account id' . $this->accountId);
            $url = $this->domainName . '/offeryem?action=billoffer&userid=' . Session::get('userId') .
                '&mobile=' . $this->mobile . '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
                '&offerkey=' . $this->offerId . '&method=Renew' . '&solfa=' . Session::get('is_loan');
            // dd($url);
            $Payments = new BillPaymentService();
            $Payments->processPayment(
                $url,
                $this->mobile,
                $this->accountId,
                'تسديد ياقات يمن موبايل'
            );
        } else {
            session()->flash('warning', 'أختر حساب العميل أو تأكد من رقم هاتفة');
        }
    }
    // End YMobile

    // Start You

    public function you_balance()
    {
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/mtn?action=bill&userid='  . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num . '&type=' . $this->type . '&israsid=1';
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            'تسديد رصيد يو مفتوح'
        );
    }


    // Function to charge with categories
    public function chargeYouCategory()
    {
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/mtn?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num . '&type=prepaid';
        // dd($url);
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            '   شحن فوري فئات يو'
        );
    }

    // Function to renew offer
    public function YouBillOffer()
    {
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/mtnoffer?&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;
        // dd($url);
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            '   تسديد باقات يو'
        );
    }
    // end You
    // Start You

    public function Sabphone_Units()
    {
        $this->transid = $this->generateUniqueTransId();
        //  $this->transid = mt_rand(100, 999);
        $url = $this->domainName . '/sabaunits?&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            '   شحن وحدات سبأفون حسب الطلب'
        );
    }

    // Function to charge with categories
    public function SabphoneCategory()
    {
        // $if $userid==1
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/sabaphone?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;


        $url2 = $this->domainName . '/sbay?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;

        if ($this->userid == 1) {
            $url = $url;
        } else {
            $url = $url2;
        }
        // dd($url);
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            '   شحن فوري فئات سبافون'
        );
    }

    // Function to renew offer
    public function  SabphoneBillOffer()
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/sabaoffer?&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;
        // dd($url);
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            '   تسديد باقات سبأفون'
        );
    }

    public  function Aden_net_Offer()
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/adenet?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;
        // dd($url);
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            'تسديد  باقات عدن نت'
        );
    }
    // end You

    // تسديد رصيد واي لم يتم تحديد النسبة في رصيد واي
    public  function why_Bill_balance()
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/why?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&rasid=1' .
            '&num=' . $this->num;
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            'تسديد رصيد  واي'
        );
    }

    public function updatedSelectedPackage($value)
    {
        // Decode the selected package JSON to get the values
        $selected = json_decode($value, true);
        $this->quantity = $selected['quantity'];
        $this->unified_code = $selected['unified_code'];
    }
    // تسديد باقات واي
    public  function why_offers_bill()
    {
        $this->transid = $this->generateUniqueTransId();
        // $this->transid = mt_rand(100, 999);
        if ($this->quantity && $this->unified_code) {
            // Build the API URL with the selected values
            $url = $this->domainName . '/why?action=bill&userid=' . Session::get('userId') .
                '&mobile=' . $this->mobile .
                '&transid=' . $this->transid .
                '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
                '&num=' . $this->quantity .
                '&packageid=' . $this->unified_code; // Send the unified_code as the package ID

            // Debug URL (optional)
            // dd($url);

            // Call payment service (if applicable)
            $Payments = new BillPaymentService();
            $Payments->processPayment($url, $this->mobile, $this->accountId, 'تسديد باقات واي');
        } else {
            // Handle case where no package is selected
            session()->flash('error', 'Please select a package.');
        }
    }


    // public function updatedInputValue()
    // {
    //     $this->showDiv = str_starts_with($this->inputValue, '77');
    //     // $this->showDiv =
    //     // if(
    //     // str_starts_with($this->inputNumber, 77)){
    //     //     $this->showDiv =true;
    //     // };
    // }

    //  why Charge
    public  function why_Charge()
    {
        // $this->transid = mt_rand(100, 999);
        $this->transid = $this->generateUniqueTransId();
        $url = $this->domainName . '/why?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $this->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $this->mobile) .
            '&num=' . $this->num;
        $Payments = new BillPaymentService();
        $Payments->processPayment(
            $url,
            $this->mobile,
            $this->accountId,
            '  شحن فوري واي'
        );
    }

    // public function updatedInputNumber($value)
    // {
    //     // Check if the input starts with a custom number, e.g., "123"
    //     if (strpos($value, '77') === 0) {
    //         $this->showDiv = true;
    //     } else {
    //         $this->showDiv = false;
    //     }
    // }
    public function render()
    {
        $accounts = DB::table('ifrs_accounts')->get();
        $categories = YMCatogray::all();
        $offers = OffersModel::all();
        $you_offers = YouOffers::all();
        return view('livewire.recharge-ballance', [
            // return view('livewire.recharge-ballance', [
            'accounts' => $accounts,
            'categories' => $categories,
            'offers' => $offers,
            'you_offers' => $you_offers,
            // 'responseData' => $this->responseData,
        ]);
        // return view('livewire.recharge-balance2'
        //       );
    }

    // public function render()
    // {
    //     return view('livewire.recharge-ballance');
    //     // // return view('livewire.recharge-ballance');
    //     // view('filament.clusters.charge-sys.pages.ballance-recharge-view');
    // }
}
