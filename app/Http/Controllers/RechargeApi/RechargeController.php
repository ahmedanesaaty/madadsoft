<?php

namespace App\Http\Controllers\RechargeApi;

use App\Filament\Clusters\ChargeSys;
use App\Helpers\Accounting;
use App\Http\Controllers\Controller;
use App\Models\SabaphoneModel;
use App\Models\YemenNetOffers;
use App\Models\YM_bill_ballance_table;
use App\Models\YouOffers;
use App\Transactions\JournalEntry;
use Carbon\Carbon;
use IFRS\Models\LineItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ApiController extends Controller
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

    public function __construct()
    {
        $this->domainName = config('api.domain_name');
        $this->credentials = config('api.credentials');
        $this->transid = mt_rand(100, 999);
        Config::set('auth.providers.customer_wallet.model', 'App\Models\CustomerWallet');
        // $this->hashPassword = md5($this->Password);
    }

    public function generateToken($transid, $mobile)
    {
        $credentials = $this->getCredentials(Session::get('userId'));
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

    // الأستعلام عن الرصيد يمن موبايل
    public  function query_balance(Request $reqs)
    {
        $url = $this->domainName . '/yem?action=query&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile);
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(trans('messages.success'));
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
    }

    public function bill_balanceapi(Request $reqs)
    {
        // Generate the URL for the external API request
        $url = $this->domainName . '/yem?action=bill&userid=' . $reqs->userId .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' .
            $this->GenerateToken($this->transid, $reqs->mobile) .
            '&amount=' . $reqs->amount;

        // Make the HTTP request
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // Check if the response from the API was successful
        if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
            // If successful, create a new record in YM_bill_ballance_table
            // $resdata = YM_bill_ballance_table::create([
            //     'userId' => $reqs->userId,
            //     'Op_type' => 'تسديد رصيد يمن موبايل',
            //     'Op_resultCode' => $responseBody['resultCode'],
            //     'Op_resultDesc' => $responseBody['resultDesc'],
            //     'mobile' => $reqs->mobile,
            //     'amount' => $reqs->amount,
            //     'Op_transid' => $responseBody['transid'],
            //     'Op_ref_id' => $responseBody['ref_id'] ?? null,
            //     'price' => $responseBody['price'] ?? null,
            //     'Account_id' => $reqs->id,
            // ]);
            // Call additional processing if needed
            // $helper = new Accounting();
            // $helper->InTranseferBallance($resdata->id);
            // Return JSON response for a successful operation
            return response()->json([
                'success' => true,
                'message' => $responseBody['resultDesc'],
                'data' => $responseBody,
                // 'data' => $resdata
            ], 200);
        } else {
            // If the response indicates a failure, return the failure message
            return response()->json([
                'success' => false,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
            ], $statusCode);
        }
    }

    // تسديد رصيد يمن موبايل2
    public  function bill_ballance(Request $reqs)
    {
        // return $reqs->id;
        $url = $this->domainName . '/yem?action=bill&userid=' . $reqs->userId .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' .
            $this->GenerateToken($this->transid, $reqs->mobile) .
            '&amount=' . $reqs->amount;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        return  $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => 'تسديد رصيد يمن موبايل',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                'amount' => $reqs['amount'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            return redirect()->route('Ballance.view');
        } else {

            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
    }

    // $transfer = YM_bill_ballance_table::where('Account_id', $resdata->Account_id)->first();
    // return $transfer;
    // شحن فوري فئات يمن موبايل2
    public  function YM_Catograys(Request $reqs)
    {
        $url = $this->domainName . '/yem?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&amount=' . $reqs->amount;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        //  $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => 'شحن فوري فئات يمن موبايل',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                'amount' => $reqs['amount'],
                // 'Op_sequenceId' => $response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            return redirect()->route('Grades.index');
        } else {
            toastr()->warning($response['resultDesc']);

            return redirect()->route('Grades.index');
        }
    }

    //  استعلام الباقات يمن موبايل2
    public  function Queryoffers(Request $reqs)
    {
        $url = $this->domainName . '/yem?action=queryoffer&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile);
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(trans('messages.success'));
            // return redirect()->route('Grades.index');
        } else {
            toastr()->warning($response['resultDesc']);
        }
        // Carbon::class
        return view('pages.Grades.Grades', ['queryofferdata' => $responseBody]);
    }

    // فحص السلفه
    public  function query_solfa(Request $reqs)
    {
        $mobile = $reqs->input('mobile');
        // Save the input value in the session
        $reqs->session()->put('mobile', $mobile);
        // Redirect back to the form with the input value in session
        // return redirect()->back()->withInput();
        $url = $this->domainName . '/yem?action=solfa&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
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
            toastr()->success($responseBody['message']);
        } else {
            // return $response['resultDesc'];
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', [
            'responseData' => $responseBody,
            'mobile' => $mobile
        ]);
    }
    // تسديد باقه او تجديدها

    // تسديد باقات يمن موبايل
    public  function offeryem(Request $reqs)
    {
        $url = $this->domainName . '/offeryem?action=billoffer&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&offerkey=' . $reqs->offerid . '&method=Renew' . '&solfa=' . Session::get('is_loan');
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        // $Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success($response['resultDesc']);
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => 'تسديد باقات يمن موبايل',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
    }

    //   تسديد باقات وأرصدة يمن نت
    public  function YemenNetAdsl_Query(Request $reqs)
    {
        $url = $this->domainName . '/post?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&amount=' . $reqs->amount .
            '&type=' . $reqs->type;
        //  '&offerkey='.$reqs->offerid.'&method=Renew'.'&solfa='.Session::get('is_loan');
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success($response['resultDesc']);
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
    }
    //   تسديد باقات وأرصدة يمن نت
    public  function YemenNetAdsl(Request $reqs)
    {
        $url = $this->domainName . '/post?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&amount=' . $reqs->amount .
            '&type=' . $reqs->type;
        //  '&offerkey='.$reqs->offerid.'&method=Renew'.'&solfa='.Session::get('is_loan');
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success($response['resultDesc']);
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
    }
    // تسديد ارصدة وباقات يمن فورجي

    public  function Yemen4G(Request $reqs)
    {
        $url = $this->domainName . '/yem4g?
       &mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            // '&userid=' . $this->Userid .
            '&action=bill' .
            '&amount=' . $reqs->amount .
            '&type=' . $reqs->type;
        //  '&offerkey='.$reqs->offerid.'&method=Renew'.'&solfa='.Session::get('is_loan');
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success($response['resultDesc']);
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
    }

    // تسديد رصيد يو مفتوح
    public  function You_Balance(Request $reqs)
    {
        $url = $this->domainName . '/mtn?action=bill&userid='  . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num . '&type=' . $reqs->type . '&israsid=1';
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        if ($response['resultCode'] == 0) {
            toastr()->success($response['resultDesc']);
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => 'تسديد رصيد يو ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }

        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    //    شحن فوري يو
    public  function You_Charge(Request $reqs)
    {
        $url = $this->domainName . '/mtn?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num . '&type=prepaid';
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success($response['resultDesc']);
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => ' شحن فوري يو ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
            return redirect()->route('Ballance.view');
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    //   باقات يو
    public  function You_offers(Request $reqs)
    {
        $url = $this->domainName . '/mtnoffer?&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid . '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => '  باقات يو ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    // تسديد رصيد واي لم يتم تحديد النسبة في رصيد واي
    public  function why_Bill_balance(Request $reqs)
    {
        $url = $this->domainName . '/why?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&rasid=1' .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    // تسديد باقات واي
    public  function why_offers_bill(Request $reqs)
    {
        $url = $this->domainName . '/why?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num .
            '&packageid=' . $reqs->packageid;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        // return $responseBody;
        //$Reqamount=$reqs->Amount;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => ' باقات واي   ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    //  why Charge
    public  function why_Charge(Request $reqs)
    {
        $url = $this->domainName . '/why?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => ' شحن فوري واي   ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    // End why Section
    public  function Sabphone_Units(Request $reqs)
    {
        $url = $this->domainName . '/sabaunits?&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        $responseBody;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => 'شحن وحدات سبافون حسب الطلب',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    // Sabaphone Offers Bill
    public  function Sab_bill_Offer(Request $reqs)
    {
        $url = $this->domainName . '/sabaoffer?&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        return $responseBody;
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => ' باقات سبافون   ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                // 'amount' =>$reqs['amount'],
                // 'Op_sequenceId' =>$response['sequenceId'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    //  Sabaphone Offers Bill
    public  function Sab_Charge_bill(Request $reqs)
    {
        $url = $this->domainName . '/sabaphone?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => ' شحن فوري فئات سبافون   ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->route('Ballance.view');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    public  function Sab_Charge_bill_north(Request $reqs)
    {
        $url = $this->domainName . '/sbay?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => ' شحن فوري فئات سبافون جنوب ',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->back();
            // return redirect()->route('Grades.index');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }

    public  function Aden_net_Offer(Request $reqs)
    {
        $url = $this->domainName . '/adenet?action=bill&userid=' . Session::get('userId') .
            '&mobile=' . $reqs->mobile .
            '&transid=' . $this->transid .
            '&token=' . $this->GenerateToken($this->transid, $reqs->mobile) .
            '&num=' . $reqs->num;
        $response = Http::withoutVerifying()->post($url);
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        if ($response['resultCode'] == 0) {
            toastr()->success(($response['resultDesc']));
            $resdata = YM_bill_ballance_table::create([
                'userId' => Session::get('userId'),
                'Op_type' => 'تسديد باقات عدن نت',
                'Op_resultCode' => $response['resultCode'],
                'Op_resultDesc' => $response['resultDesc'],
                'mobile' => $reqs['mobile'],
                'Op_transid' => $response['transid'],
                'Op_ref_id' => $response['ref_id'],
                'price' => $response['price'],
                'Account_id' => $reqs['id'],
            ]);
            $resdata->save();
            $helper = new Accounting();
            $helper->InTranseferBallance($resdata->id);
        } else {
            toastr()->warning($response['resultDesc']);
            return redirect()->back();
            // return redirect()->route('Grades.index');
        }
        return view('recharge.pages.Ballance.BallanceOffers', ['responseDataYou' => $responseBody]);
    }
}
