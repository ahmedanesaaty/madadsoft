<?php
namespace App\Http\Controllers\RechargeApi;

use App\Http\Controllers\Controller;
use App\BillService\YemenMobileService;
use App\BillService\TransactionService;
use App\Models\CustomerWallet;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class YemenMobileController extends Controller
{
    private YemenMobileService $yemenMobileService;
    private TransactionService $transactionService;

    public function __construct(YemenMobileService $yemenMobileService, TransactionService $transactionService)
    {
        $this->yemenMobileService = $yemenMobileService;
        $this->transactionService = $transactionService;
    }

// Yemen Mobile
public function YM_bill_balanceapi(Request $request): JsonResponse
    {
        $user = $this->getAuthenticatedUser();

        // if (!$this->hasEnoughBalance($user, $request->amount)) {
        //     return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        // }

        $url = $this->yemenMobileService->generateYMBillBalanceUrl([
            'userId' => $request->userId,
            'mobile' => $request->mobile,
            'amount' => $request->amount
        ]);

        $response = $this->yemenMobileService->makeApiRequest($url);

        return $this->handleBillBalanceApiResponse($response, $user, $request);
    }

    public function offeryem(Request $request): JsonResponse
    {
        $user = $this->getAuthenticatedUser();

        if (!$this->hasEnoughBalance($user, $request->amount)) {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }

        $url = $this->yemenMobileService->generateYMOfferUrl([
            'userId' => $request->userId,
            'mobile' => $request->mobile,
            'offerId' => $request->offerid,
            'solfa' => $request->solfa
        ]);

        $response = $this->yemenMobileService->makeApiRequest($url);

        return $this->handleApiResponse($response, $user, $request);
    }

    public function You_ballance_api(Request $request): JsonResponse
    {
        $user = $this->getAuthenticatedUser();

        if (!$this->hasEnoughBalance($user, $request->amount)) {
            return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
        }

        $url = $this->yemenMobileService->generateYouBalanceUrl([
            'userId' => $request->userId,
            'mobile' => $request->mobile,
            'num' => $request->num,
            'type' => $request->type
        ]);

        $response = $this->yemenMobileService->makeApiRequest($url);

        return $this->handleBalanceApiResponse($response, $user, $request);
    }


    private function getAuthenticatedUser(): CustomerWallet
    {
        $userId = auth('api')->user()->id;
        return CustomerWallet::with('wallet')->findOrFail($userId);
    }

    private function hasEnoughBalance(CustomerWallet $user, float $amount): bool
    {
        return $user->balance >= $amount;
    }

    private function handleApiResponse(array $response, CustomerWallet $user, Request $request): JsonResponse
    {
        $responseBody = $response['body'];

        if (!isset($responseBody['resultCode']) || $responseBody['resultCode'] !== 0) {
            return response()->json([
                'success' => false,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
                'isDone' => $responseBody['resultCode'] ?? null,
            ], $response['statusCode']);
        }

        $transaction = $this->transactionService->processTransaction($responseBody, $user, $request->all());

        return response()->json([
            'success' => true,
            'message' => $responseBody['resultDesc'],
            'IsDone' => $responseBody['resultCode'],
            'data' => $responseBody,
        ], 200);
    }

    private function handleBalanceApiResponse(array $response, CustomerWallet $user, Request $request): JsonResponse
    {
        $responseBody = $response['body'];

        if (!isset($responseBody['resultCode']) || $responseBody['resultCode'] !== 0) {
            return response()->json([
                'success' => false,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
            ], $response['statusCode']);
        }

        $transaction = $this->transactionService->processTransaction(
            $responseBody,
            $user,
            $request->all(),
            'تسديد رصيد يو مفتوح'
        );

        return response()->json([
            'success' => true,
            'message' => $responseBody['resultDesc'],
            'data' => $responseBody,
            'transid' => $this->yemenMobileService->transid,
        ], 200);
    }

    private function handleBillBalanceApiResponse(array $response, CustomerWallet $user, Request $request): JsonResponse
    {
        $responseBody = $response['body'];

        if (!isset($responseBody['resultCode']) || $responseBody['resultCode'] !== 0) {
            return response()->json([
                'success' => false,
                'message' => $responseBody['resultDesc'] ?? 'Operation failed',
            ], $response['statusCode']);
        }

        $transaction = $this->transactionService->processTransaction(
            $responseBody,
            $user,
            $request->all(),
            'تسديد رصيد يمن موبايل'
        );

        return response()->json([
            'success' => true,
            'message' => $responseBody['resultDesc'],
            'data' => $responseBody,
        ], 200);
    }
}

// keytool -genkeypair -v -keystore New-Wallet-key.keystore
// -alias New-Wallet-key -keyalg RSA -keysize 2048 -validity 10000
