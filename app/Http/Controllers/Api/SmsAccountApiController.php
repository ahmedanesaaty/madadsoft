<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsAccount;
use App\Models\TblAccount;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SmsAccountApiController extends Controller
{
    /* ---------------------- أدوات استجابة موحّدة ---------------------- */
    private function ok(string $message, $data = null, int $status = 200, array $extra = [])
    {
        $base = ['success' => true, 'message' => $message];
        if (! is_null($data)) {
            $base['data'] = $data;
        }

        return response()->json(array_merge($base, $extra), $status);
    }

    private function fail(string $code, string $message, int $status = 422, array $extra = [])
    {
        return response()->json([
            'success' => false,
            'error'   => array_merge([
                'code'    => $code,
                'message' => $message,
            ], $extra),
        ], $status);
    }

    /* ---------------------- منطق تحديد الجهة كما هو ---------------------- */
    private function resolveEntityId($user): ?int
    {
        return $user->entity_id
            ?? optional($user->entity)->id
            ?? optional($user->currentTeam)->id
            ?? ($user->current_team_id ?? null);
    }

    private function toBoolInt($value, ?int $default = null): ?int
    {
        if ($value === null && $default !== null) {
            return $default;
        }

        $truthy = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        return $truthy === null ? null : (int) $truthy; // 1 or 0
    }

    /* ---------------------- الفهارس (بدون فلاتر إضافية) ---------------------- */
    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $limit  = (int) ($request->integer('limit') ?: 100);
        $offset = (int) ($request->integer('offset') ?: 0);

        $rows = SmsAccount::query()
            ->where('entity_id', (int) $entityId)
            ->with(['currency:id,currencie_name']) // 👈 تحميل اسم العملة
            ->orderBy('id', 'desc')
            ->offset($offset)
            ->limit($limit)
            ->get([
                'id',
                'account_id',
                'phone_number',
                'account_name',
                'transfer_type',
                'active',
                'note',
                'currency_id',
                'target_name',
                'entity_id',
                'created_at',
                'updated_at',
            ]);

        // ✅ هنا التغيير: data = مصفوفة سجلات مباشرة، و entity_id/count خارجها
        return $this->ok(
            'تم الجلب بنجاح.',
            $rows,
            200,
            [
                'entity_id' => (int) $entityId,
                'count'     => $rows->count(),
            ]
        );
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $row = SmsAccount::query()
            ->where('entity_id', (int) $entityId)
            ->where('id', $id)
            ->with(['currency:id,currencie_name']) // 👈 تحميل اسم العملة
            ->first([
                'id',
                'account_id',
                'phone_number',
                'account_name',
                'transfer_type',
                'active',
                'note',
                'currency_id',
                'target_name',
                'entity_id',
                'created_at',
                'updated_at',
            ]);

        if (! $row) {
            return $this->fail('not_found_or_forbidden', 'السجل غير موجود أو غير تابع لجهتك.', 404);
        }

        return $this->ok('تم الجلب بنجاح.', $row);
    }

    /* ---------------------- الإضافة ---------------------- */
    public function store(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $validator = Validator::make($request->all(), [
            'account_id'     => ['required', 'integer', 'min:1'],          // نرسل الـ ID فقط
            'phone_number'   => 'required|string|max:20',
            'transfer_type'  => ['nullable','integer', Rule::in([1, 2])],  // 1 قبض، 2 توريد
            'active'         => ['nullable'],
            'note'           => 'nullable|string|max:1000',
            'currency_id'    => ['nullable','integer','min:0'],            // 0 = كافة العملات
            'all_currencies' => ['nullable'],                              // زر كافة العملات
            'target_name'    => 'nullable|string|max:191',
        ], [
            'account_id.required'   => 'معرّف الحساب مطلوب.',
            'account_id.integer'    => 'معرّف الحساب غير صحيح.',
            'account_id.min'        => 'معرّف الحساب غير صحيح.',
            'phone_number.required' => 'رقم الهاتف مطلوب.',
            'phone_number.max'      => 'رقم الهاتف طويل.',
            'transfer_type.in'      => 'نوع العملية يجب أن يكون 1 (قبض) أو 2 (توريد).',
            'note.max'              => 'الملاحظة طويلة.',
            'target_name.max'       => 'اسم الجهة طويل.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        // التحقق من الحساب (ضمن نفس الجهة ومفعّل)
        $account = TblAccount::query()
            ->where('entity_id', (int) $entityId)
            ->where('id', (int) $v['account_id'])
            ->where('active', true)
            ->first(['id', 'account_name']);

        if (! $account) {
            return $this->fail(
                'invalid_account',
                'الحساب غير موجود أو غير مفعّل ضمن الجهة الحالية.',
                422
            );
        }

        // منطق كافّة العملات / عملة معيّنة
        $allCurrenciesFlag = filter_var($v['all_currencies'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($allCurrenciesFlag) {
            // ✅ كافّة العملات → نخزّن 0
            $currencyId = 0;
        } else {
            // ليس كافة العملات
            if (array_key_exists('currency_id', $v) && (int) $v['currency_id'] > 0) {
                $exists = DB::table('currencies')
                    ->where('entity_id', (int) $entityId)
                    ->where('id', (int) $v['currency_id'])
                    ->exists();

                if (! $exists) {
                    return $this->fail('invalid_currency', 'العملة غير موجودة ضمن الجهة الحالية.', 422);
                }

                $currencyId = (int) $v['currency_id'];
            } else {
                // لا كافة العملات ولا عملة محددة → نخزّن null
                $currencyId = null;
            }
        }

        $payload = [
            'entity_id'     => (int) $entityId,
            'account_id'    => (int) $account->id,
            'account_name'  => trim($account->account_name), // الاسم من tbl_accounts
            'phone_number'  => trim($v['phone_number']),
            'transfer_type' => array_key_exists('transfer_type', $v) ? (int) $v['transfer_type'] : null,
            'active'        => array_key_exists('active', $v) ? $this->toBoolInt($v['active'], 1) : 1,
            'note'          => $v['note'] ?? null,
            'currency_id'   => $currencyId,
            'target_name'   => $v['target_name'] ?? null,
            'created_at'    => now(),
            'updated_at'    => now(),
        ];

        try {
            $id = DB::table((new SmsAccount)->getTable())->insertGetId($payload);

            $row = SmsAccount::query()
                ->where('entity_id', (int) $entityId)
                ->where('id', $id)
                ->with(['currency:id,currencie_name']) // 👈 تحميل اسم العملة
                ->first([
                    'id',
                    'account_id',
                    'phone_number',
                    'account_name',
                    'transfer_type',
                    'active',
                    'note',
                    'currency_id',
                    'target_name',
                    'entity_id',
                    'created_at',
                    'updated_at',
                ]);

            return $this->ok('تمت الإضافة بنجاح من الخادم.', $row, 201)
                ->header('X-Insert-Id', (string) $id);

        } catch (QueryException $e) {
            return $this->fail('db_insert_error', 'فشل حفظ البيانات في قاعدة البيانات.', 422, [
                'sqlstate'       => $e->errorInfo[0] ?? null,
                'driver_code'    => $e->errorInfo[1] ?? null,
                'driver_message' => $e->errorInfo[2] ?? $e->getMessage(),
            ]);
        }
    }

    /* ---------------------- التعديل (يدعم account_id + all_currencies) ---------------------- */
    public function update(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $exists = SmsAccount::query()
            ->where('entity_id', (int) $entityId)
            ->where('id', $id)
            ->exists();

        if (! $exists) {
            return $this->fail('not_found_or_forbidden', 'السجل غير موجود أو غير تابع لجهتك.', 404);
        }

        $validator = Validator::make($request->all(), [
            'account_id'    => ['sometimes','integer','min:1'],
            'phone_number'  => 'sometimes|string|max:20',
            'transfer_type' => ['sometimes','nullable','integer', Rule::in([1, 2])],
            'active'        => ['sometimes','nullable'],
            'note'          => ['sometimes','nullable','string','max:1000'],
            'currency_id'   => ['sometimes','nullable','integer','min:0'],
            'all_currencies'=> ['sometimes'],
            'target_name'   => ['sometimes','nullable','string','max:191'],
        ], [
            'account_id.integer'    => 'معرّف الحساب غير صحيح.',
            'account_id.min'        => 'معرّف الحساب غير صحيح.',
            'phone_number.max'      => 'رقم الهاتف طويل.',
            'transfer_type.in'      => 'نوع العملية يجب أن يكون 1 (قبض) أو 2 (توريد).',
            'note.max'              => 'الملاحظة طويلة.',
            'target_name.max'       => 'اسم الجهة طويل.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        if (empty($v)) {
            return $this->fail('no_fields', 'لم يتم إرسال أي حقول للتعديل.', 422);
        }

        $update = [];

        // ✅ تغيير الحساب (مع تحديث account_name من tbl_accounts)
        if (array_key_exists('account_id', $v)) {
            $account = TblAccount::query()
                ->where('entity_id', (int) $entityId)
                ->where('id', (int) $v['account_id'])
                ->where('active', true)
                ->first(['id', 'account_name']);

            if (! $account) {
                return $this->fail(
                    'invalid_account',
                    'الحساب غير موجود أو غير مفعّل ضمن الجهة الحالية.',
                    422
                );
            }

            $update['account_id']   = (int) $account->id;
            $update['account_name'] = trim($account->account_name);
        }

        if (array_key_exists('phone_number', $v)) {
            $update['phone_number'] = trim((string) $v['phone_number']);
        }

        if (array_key_exists('transfer_type', $v)) {
            $update['transfer_type'] = $v['transfer_type'] !== null ? (int) $v['transfer_type'] : null;
        }

        if (array_key_exists('active', $v)) {
            $ai = $this->toBoolInt($v['active']);
            if ($ai === null) {
                return $this->fail('invalid_active', 'قيمة active غير صحيحة. استخدم true/false أو 1/0.', 422);
            }
            $update['active'] = $ai;
        }

        if (array_key_exists('note', $v)) {
            $update['note'] = $v['note'];
        }

        // ✅ منطق كافّة العملات / عملة معيّنة في التعديل
        if (array_key_exists('currency_id', $v) || array_key_exists('all_currencies', $v)) {
            $allCurrenciesFlag = filter_var($v['all_currencies'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if ($allCurrenciesFlag) {
                // كافة العملات → نخزن 0
                $currencyId = 0;
            } else {
                if (array_key_exists('currency_id', $v) && (int) $v['currency_id'] > 0) {
                    $existsCur = DB::table('currencies')
                        ->where('entity_id', (int) $entityId)
                        ->where('id', (int) $v['currency_id'])
                        ->exists();

                    if (! $existsCur) {
                        return $this->fail('invalid_currency', 'العملة غير موجودة ضمن الجهة الحالية.', 422);
                    }

                    $currencyId = (int) $v['currency_id'];
                } else {
                    // لا كافة العملات ولا عملة محددة → null
                    $currencyId = null;
                }
            }

            $update['currency_id'] = $currencyId;
        }

        if (array_key_exists('target_name', $v)) {
            $update['target_name'] = $v['target_name'];
        }

        if (empty($update)) {
            return $this->fail('no_fields', 'لم يتم إرسال أي حقول للتعديل.', 422);
        }

        $update['updated_at'] = now();

        DB::table((new SmsAccount)->getTable())
            ->where('entity_id', (int) $entityId)
            ->where('id', $id)
            ->update($update);

        // ✅ لا نرجّع السجل، فقط رسالة نجاح
        return $this->ok('تم تحديث السجل بنجاح.');
    }

    /* ---------------------- الحذف ---------------------- */
    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $row = SmsAccount::query()
            ->where('entity_id', (int) $entityId)
            ->where('id', $id)
            ->with(['currency:id,currencie_name']) // 👈 تحميل اسم العملة
            ->first([
                'id',
                'account_id',
                'phone_number',
                'account_name',
                'transfer_type',
                'active',
                'note',
                'currency_id',
                'target_name',
                'entity_id',
                'created_at',
                'updated_at',
            ]);

        if (! $row) {
            return $this->fail('not_found_or_forbidden', 'السجل غير موجود أو غير تابع لجهتك.', 404);
        }

        DB::table((new SmsAccount)->getTable())
            ->where('entity_id', (int) $entityId)
            ->where('id', $id)
            ->delete();

        return $this->ok('تم حذف السجل بنجاح.', $row);
    }
}
