<?php

namespace App\Http\Controllers\Api\Acount;

use App\Http\Controllers\Controller;
use App\Models\Accounts\CashSale;
use App\Models\Accounts\LineItem;
use App\Traits\GeneralTrait;
use IFRS\Exceptions\MainAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CashSaleController extends Controller

{
    use GeneralTrait;
    public function index(Request $request)
    {

        $cashSales = CashSale::with(['account', 'lineItems.account', 'currency']);

        if ($request->has('is_posted')) {
            $isPosted = filter_var($request->is_posted, FILTER_VALIDATE_BOOLEAN);
            if ($isPosted) {
                $cashSales->has('ledgers');
            } else {
                $cashSales->doesntHave('ledgers');
            }
        }

        $cashSales = $cashSales->orderBy('transaction_date', 'desc')->get();

        return $this->returnData('cashSales', $cashSales, 'تم بنجاح');
      }


    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'transaction_date' => 'required|date',
        'account_id' => 'required|exists:accounts,id',
        'lineItems.account_id' => 'required|exists:accounts,id',
        'lineItems.amount' => 'required|numeric|min:0',
        'currency_id' => 'required|exists:currencies,id',
        'reference' => 'nullable|string|max:255',
        'narration' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    try {
        DB::beginTransaction();

        $data = $request->all();
        $data['transaction_type'] = 'CS';
        $data['doc_type'] = 7;
        $data['credited'] = false;

        // إنشاء سند القبض
        $cashSale = CashSale::create($data);

        // إضافة البنود
        $lineItemData = [
            'account_id' => $request->input('lineItems.account_id'),
            'amount' => $request->input('lineItems.amount'),
            'narration' => $request->input('narration'),
            'quantity' => 1,
            'credited' => true,
        ];

        $lineItem = new LineItem($lineItemData);
        $cashSale->addJournalItem($lineItem);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء سند القبض بنجاح',
            'data' => $cashSale->load(['account', 'lineItems.account', 'currency'])
        ], 201);

    } catch (MainAccount $e) {
        DB::rollBack();
        return response()->json(['message' => $e->getMessage()], 400);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['message' => 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage()], 500);
    }
}

/**
 * ترحيل سند القبض
 */
public function post($id)
{
    try {
        DB::beginTransaction();

        $cashSale = CashSale::findOrFail($id);

        // التحقق من أن السند غير مرحلة مسبقاً
        if ($cashSale->is_posted) {
            return response()->json([
                'success' => false,
                'message' => 'السند مرحلة بالفعل'
            ], 422);
        }

        // ترحيل السند
        $cashSale->post();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'تم ترحيل سند القبض بنجاح',
            'data' => $cashSale->load(['account', 'lineItems.account', 'currency'])
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'لم يتم العثور على سند القبض'
        ], 404);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء ترحيل السند: ' . $e->getMessage()
        ], 500);
    }
}






    public function destroy(CashSale $cashSale)
    {
        if ($cashSale->is_posted) {
            return response()->json(['message' => 'لا يمكن حذف سند مقبوضات مرحلة'], 422);
        }

        try {
            DB::beginTransaction();
            $cashSale->lineItems()->delete();
            $cashSale->delete();
            DB::commit();

            return response()->json(['message' => 'تم حذف سند المقبوضات بنجاح']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'حدث خطأ أثناء حذف البيانات: ' . $e->getMessage()], 500);
        }
    }


}
