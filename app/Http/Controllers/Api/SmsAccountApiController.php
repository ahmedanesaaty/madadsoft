<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsAccount;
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
        if (!is_null($data)) $base['data'] = $data;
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
        if ($value === null && $default !== null) return $default;
        $truthy = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        return $truthy === null ? null : (int) $truthy; // 1 or 0
    }

    /* ---------------------- الفهارس (بلا أي فلاتر إضافية) ---------------------- */
    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) return response()->json(['message' => 'Unauthorized'], 401);

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        // لا search ولا active ولا transfer_type ولا currency_id
        // فقط حسب التوكن + حد/إزاحة اختيارية للسرعة
        $limit  = (int) ($request->integer('limit') ?: 100);
        $offset = (int) ($request->integer('offset') ?: 0);

        $rows = SmsAccount::query()
            ->where('entity_id', (int)$entityId)
            ->orderBy('id', 'desc')
            ->offset($offset)
            ->limit($limit)
            ->get([
                'id','phone_number','account_name','transfer_type','active','note',
                'currency_id','target_name',
                'entity_id','created_at','updated_at'
            ]);

        return $this->ok('تم الجلب بنجاح.', [
            'entity_id' => (int)$entityId,
            'count'     => $rows->count(),
            'items'     => $rows,
        ]);
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) return response()->json(['message' => 'Unauthorized'], 401);

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $row = SmsAccount::query()
            ->where('entity_id', (int)$entityId)
            ->where('id', $id)
            ->first([
                'id','phone_number','account_name','transfer_type','active','note',
                'currency_id','target_name',
                'entity_id','created_at','updated_at'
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
        if (! $user) return response()->json(['message' => 'Unauthorized'], 401);

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $validator = Validator::make($request->all(), [
            'phone_number'  => 'required|string|max:20',
            'account_name'  => 'required|string|max:191',
            'transfer_type' => ['nullable','integer', Rule::in([1,2])], // 1 قبض، 2 توريد
            'active'        => ['nullable'],
            'note'          => 'nullable|string|max:1000',
            'currency_id'   => ['nullable','integer','min:0'],          // 0 = كافة العملات
            'target_name'   => 'nullable|string|max:191',
        ], [
            'phone_number.required' => 'رقم الهاتف مطلوب.',
            'phone_number.max'      => 'رقم الهاتف طويل.',
            'account_name.required' => 'اسم الحساب مطلوب.',
            'account_name.max'      => 'اسم الحساب طويل.',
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

        // تحقق من العملة (إن أرسلت وكانت > 0)
        if (array_key_exists('currency_id', $v) && (int)$v['currency_id'] > 0) {
            $exists = DB::table('currencies')
                ->where('entity_id', (int)$entityId)
                ->where('id', (int)$v['currency_id'])
                ->exists();
            if (! $exists) {
                return $this->fail('invalid_currency', 'العملة غير موجودة ضمن الجهة الحالية.', 422);
            }
        }

        $payload = [
            'entity_id'     => (int)$entityId,
            'phone_number'  => trim($v['phone_number']),
            'account_name'  => trim($v['account_name']),
            'transfer_type' => array_key_exists('transfer_type',$v) ? (int)$v['transfer_type'] : null,
            'active'        => array_key_exists('active',$v) ? $this->toBoolInt($v['active'], 1) : 1,
            'note'          => $v['note'] ?? null,
            'currency_id'   => array_key_exists('currency_id',$v) ? (int)$v['currency_id'] : null, // 0 أو id أو null
            'target_name'   => $v['target_name'] ?? null,
            'created_at'    => now(),
            'updated_at'    => now(),
        ];

        try {
            $id = DB::table((new SmsAccount)->getTable())->insertGetId($payload);

            $row = SmsAccount::query()
                ->where('entity_id',(int)$entityId)
                ->where('id',$id)
                ->first([
                    'id','phone_number','account_name','transfer_type','active','note',
                    'currency_id','target_name',
                    'entity_id','created_at','updated_at'
                ]);

            return $this->ok('تمت الإضافة بنجاح من الخادم.', $row, 201)
                ->header('X-Insert-Id', (string)$id);

        } catch (QueryException $e) {
            return $this->fail('db_insert_error', 'فشل حفظ البيانات في قاعدة البيانات.', 422, [
                'sqlstate'       => $e->errorInfo[0] ?? null,
                'driver_code'    => $e->errorInfo[1] ?? null,
                'driver_message' => $e->errorInfo[2] ?? $e->getMessage(),
            ]);
        }
    }

    /* ---------------------- التعديل ---------------------- */
    public function update(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) return response()->json(['message' => 'Unauthorized'], 401);

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $exists = SmsAccount::query()
            ->where('entity_id',(int)$entityId)
            ->where('id',$id)
            ->exists();

        if (! $exists) {
            return $this->fail('not_found_or_forbidden', 'السجل غير موجود أو غير تابع لجهتك.', 404);
        }

        $validator = Validator::make($request->all(), [
            'phone_number'  => 'sometimes|string|max:20',
            'account_name'  => 'sometimes|string|max:191',
            'transfer_type' => ['sometimes','nullable','integer', Rule::in([1,2])],
            'active'        => ['sometimes','nullable'],
            'note'          => 'sometimes|nullable|string|max:1000',
            'currency_id'   => ['sometimes','nullable','integer','min:0'],
            'target_name'   => 'sometimes|nullable|string|max:191',
        ], [
            'account_name.max'  => 'اسم الحساب طويل.',
            'phone_number.max'  => 'رقم الهاتف طويل.',
            'transfer_type.in'  => 'نوع العملية يجب أن يكون 1 (قبض) أو 2 (توريد).',
            'note.max'          => 'الملاحظة طويلة.',
            'target_name.max'   => 'اسم الجهة طويل.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        // تحقق العملة لو مرسلة (>0)
        if (array_key_exists('currency_id', $v) && (int)$v['currency_id'] > 0) {
            $existsCur = DB::table('currencies')
                ->where('entity_id', (int)$entityId)
                ->where('id', (int)$v['currency_id'])
                ->exists();
            if (! $existsCur) {
                return $this->fail('invalid_currency', 'العملة غير موجودة ضمن الجهة الحالية.', 422);
            }
        }

        if (empty($v)) {
            return $this->fail('no_fields', 'لم يتم إرسال أي حقول للتعديل.', 422);
        }

        $update = [];

        if (array_key_exists('phone_number',$v))  $update['phone_number']  = trim((string)$v['phone_number']);
        if (array_key_exists('account_name',$v))  $update['account_name']  = trim((string)$v['account_name']);
        if (array_key_exists('transfer_type',$v)) $update['transfer_type'] = $v['transfer_type'] !== null ? (int)$v['transfer_type'] : null;

        if (array_key_exists('active',$v)) {
            $ai = $this->toBoolInt($v['active']);
            if ($ai === null) {
                return $this->fail('invalid_active', 'قيمة active غير صحيحة. استخدم true/false أو 1/0.', 422);
            }
            $update['active'] = $ai;
        }

        if (array_key_exists('note',$v))          $update['note']          = $v['note'];
        if (array_key_exists('currency_id',$v))   $update['currency_id']   = $v['currency_id'] !== null ? (int)$v['currency_id'] : null; // 0 أو id أو null
        if (array_key_exists('target_name',$v))   $update['target_name']   = $v['target_name'];

        $update['updated_at'] = now();

        DB::table((new SmsAccount)->getTable())
            ->where('entity_id',(int)$entityId)
            ->where('id',$id)
            ->update($update);

        $row = SmsAccount::query()
            ->where('entity_id',(int)$entityId)
            ->where('id',$id)
            ->first([
                'id','phone_number','account_name','transfer_type','active','note',
                'currency_id','target_name',
                'entity_id','created_at','updated_at'
            ]);

        return $this->ok('تم تحديث السجل بنجاح.', $row);
    }

    /* ---------------------- الحذف ---------------------- */
    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) return response()->json(['message' => 'Unauthorized'], 401);

        $entityId = $this->resolveEntityId($user);
        if (! $entityId) {
            return $this->fail('missing_entity', 'لا يوجد كيان مربوط بالحساب.', 422);
        }

        $row = SmsAccount::query()
            ->where('entity_id',(int)$entityId)
            ->where('id',$id)
            ->first([
                'id','phone_number','account_name','transfer_type','active','note',
                'currency_id','target_name',
                'entity_id','created_at','updated_at'
            ]);

        if (! $row) {
            return $this->fail('not_found_or_forbidden', 'السجل غير موجود أو غير تابع لجهتك.', 404);
        }

        DB::table((new SmsAccount)->getTable())
            ->where('entity_id',(int)$entityId)
            ->where('id',$id)
            ->delete();

        return $this->ok('تم حذف السجل بنجاح.', $row);
    }
}
