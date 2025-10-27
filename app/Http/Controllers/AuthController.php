<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use App\Models\Whatsapp\Contact as WhatsContact;
use App\Models\Accounts\Account as IfrsAccount;
use App\Models\DeviceLicense;
use App\Models\Accounts\Currency;
use Illuminate\Validation\ValidationException;
use App\Models\EntityEmployee; // 👈 ضروري للموديل



class AuthController extends Controller
{

    protected function entityIdFromAccount($account): int
{
    return (int) ($account->current_team_id ?? $account->id);
}



    public function deviceLogin(Request $request)
    {
        $data = $request->validate([
            'username'        => ['required','string'],
            'password'        => ['required','string'],
            'name'            => ['required','string','max:150'], // اسم الموظف
            'device_uid'      => ['required','string','max:128'],
            'device_name'     => ['nullable','string','max:255'],
            'hardware_serial' => ['nullable','string','max:255'],
            'machine_id'      => ['nullable','string','max:255'],
        ], [
            'username.required'   => 'ادخل اسم المستخدم.',
            'password.required'   => 'ادخل كلمة المرور.',
            'name.required'       => 'ادخل اسم الموظف.',
            'device_uid.required' => 'ادخل معرف الجهاز.',
        ]);

        // 1) التحقق من المستخدم
        $account = Account::where('username', trim($data['username']))->first();
        if (! $account) {
            throw ValidationException::withMessages(['username' => 'اسم المستخدم غير صحيح.']);
        }
        if (! Hash::check($data['password'], $account->password)) {
            throw ValidationException::withMessages(['password' => 'كلمة المرور غير صحيحة.']);
        }

        // 2) entity للشركة
        $entityId = $this->entityIdFromAccount($account);

        // 3) التحقق من الموظف الحقيقي (Active فقط)
        $employee = EntityEmployee::query()
            ->where('entity_id', $entityId)
            ->where('employee_name', trim($data['name']))
            ->where('active', true)
            ->first();

        if (! $employee) {
            return response()->json([
                'success' => false,
                'code'    => 'employee_not_found',
                'message' => 'الاسم غير مُضاف لدى الشركة، يرجى التواصل مع الإدارة لإضافتك.',
            ], 404);
        }

        // 4) إنشاء/تحديث ترخيص الجهاز + ربط employee_id
        $license = DeviceLicense::updateOrCreate(
            [
                'account_id' => $account->id,
                'device_uid' => trim($data['device_uid']),
            ],
            [
                'employee_id'     => $employee->id,
                'device_name'     => $data['device_name'] ?? null,
                'hardware_serial' => $data['hardware_serial'] ?? null,
                'machine_id'      => $data['machine_id'] ?? null,
                'ip_address'      => $request->ip(),
                'user_agent'      => $request->userAgent(),
            ]
        );

        // 5) فحص حالة الترخيص
        $now = now();
        $isActive = $license->status === 'active'
            && (is_null($license->starts_at) || $license->starts_at <= $now)
            && (is_null($license->ends_at)   || $license->ends_at   >= $now);

        if (! $isActive) {
            return response()->json([
                'success' => false,
                'code'    => 'license_inactive',
                'message' => 'الجهاز غير مرخّص حالياً.',
                'employee' => [
                    'id'   => $employee->id,
                    'name' => $employee->employee_name,
                ],
                'license' => [
                    'status'    => $license->status,
                    'starts_at' => $license->starts_at,
                    'ends_at'   => $license->ends_at,
                ],
            ], 403);
        }

        // 6) إصدار توكن (Sanctum)
        $token = $account->createToken('device:' . $license->device_uid . '|emp:' . $employee->id)->plainTextToken;

        // 7) رد النجاح — بدون بيانات الحساب، فقط الموظف + الترخيص
        return response()->json([
            'success'  => true,
            'token'    => $token,
            'employee' => [
                'id'   => $employee->id,
                'name' => $employee->employee_name,
            ],
            'license'  => [
                'status'    => $license->status,
                'starts_at' => $license->starts_at,
                'ends_at'   => $license->ends_at,
            ],
        ], 200);
    }




  public function issueWhatsJwt(Request $req)
{
    $user = $req->user();
    if (!$user) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'unauthorized', 'message' => 'Unauthorized']
        ], 401);
    }

    // نفس حساب الأرقام كما كنت تعمل
    $entityNum = (int) ($user->current_team_id ?? $user->entity_id ?? $user->id ?? 0);
    $waNum     = (int) ($user->id ?? 0);

    $prov = new \App\Services\WhatsProvider();

    // ✅ لا نمنع التوكن بسبب base فاضي؛ نتحقق من السر فقط عند bearer
    if (strtolower((string) $prov->authMode) === 'bearer' && ($prov->secret ?? '') === '') {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'secret_not_configured', 'message' => 'JWT secret not configured for bearer auth'],
        ], 500);
    }

    $session = $prov->sessionName($entityNum, $waNum);

    try {
        $token = $prov->token($waNum, $entityNum, $session);

        try {
            \Illuminate\Support\Facades\Log::warning('ISSUE_WHATS_JWT', [
                'alg'          => $prov->algo,
                'iss'          => config('app.url'),
                'sub'          => $waNum,
                'entity_id'    => $entityNum,
                'session'      => $session,
                'base_url'     => $prov->base,
                'auth_mode'    => $prov->authMode,
                'has_secret'   => $prov->secret !== '',
                'secret_hash'  => substr(hash('sha256', (string) $prov->secret), 0, 12),
                'token_prefix' => substr((string) $token, 0, 28),
            ]);
        } catch (\Throwable) {}

        return response()->json([
            'success' => true,
            'token'   => $token,
            'payload' => [
                'iss'       => (string) config('app.url'),
                'sub'       => $waNum,
                'entity_id' => $entityNum,
                'session'   => $session,
                'iat'       => time(),
                'nonce'     => bin2hex(random_bytes(8)),
            ],
        ], 200);

    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'token_issue_failed', 'message' => $e->getMessage()],
        ], 500);
    }
}


    public function profile(\Illuminate\Http\Request $request)
{
    $user = $request->user();
    if (! $user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // يرجّع نموذج المستخدم كما هو (يحترم $hidden في الموديل)
    return response()->json($user, 200);
}





public function createTransferDirect(\Illuminate\Http\Request $request)
{
    $entityId = $request->attributes->get('entity_id_from_jwt'); // من الميدلوير

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error' => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب لإضافة الحوالة.'],
        ], 422)->header('X-Action', 'createTransferDirect');
    }

    // الحقول المسموحة فقط (بدون أي تحقق)
    $fields = [
        'from_contact','whats_account','amount','rec_name','rec_mobile',
        'sender_name','sender_mobile','target','alt_target','currency',
        'city','note','org_msg','status','transfer_type','message_type',
        'reference_number','robot_result_message',
        'employee_id', // ✅ جديد: حفظ الموظف الذي سجّل الحوالة
    ];

    // بناء الحمولة المسموحة فقط مع تنعيم بسيط للأنواع بدون فرض قيم افتراضية
    $input   = array_intersect_key($request->all(), array_flip($fields));
    $payload = [];

    $stringKeys = [
        'from_contact','whats_account','rec_name','rec_mobile','sender_name','sender_mobile',
        'target','alt_target','currency','city','note','org_msg','reference_number','robot_result_message',
    ];
    foreach ($stringKeys as $k) {
        if (array_key_exists($k, $input)) {
            $val = $input[$k];
            if (is_string($val)) {
                $val = trim($val);
                $payload[$k] = ($val === '') ? null : $val;
            } else {
                $payload[$k] = $val;
            }
        }
    }

    if (array_key_exists('amount', $input)) {
        $val = $input['amount'];
        if (is_numeric($val)) {
            $payload['amount'] = number_format((float) $val, 3, '.', '');
        } else {
            $payload['amount'] = $val; // يمر كما هو إن لم يكن رقمًا
        }
    }

    foreach (['status','transfer_type','message_type'] as $k) {
        if (array_key_exists($k, $input)) {
            $payload[$k] = is_numeric($input[$k]) ? (int) $input[$k] : $input[$k];
        }
    }

    // ✅ جديد: employee_id (نحتفظ به كما أرسل، ونحوّله لعدد صحيح إن كان رقمًا)
    if (array_key_exists('employee_id', $input)) {
        $payload['employee_id'] = is_numeric($input['employee_id']) ? (int) $input['employee_id'] : $input['employee_id'];
    }

    $payload['entity_id']  = (int) $entityId;
    $payload['created_at'] = now();
    $payload['updated_at'] = now();

    try {
        // إدخال مباشر في الجدول داخل معاملة بسيطة
        $id = \Illuminate\Support\Facades\DB::transaction(function () use ($payload) {
            return \Illuminate\Support\Facades\DB::table('whats_transfers')->insertGetId($payload);
        });

        // نقرأ السجل المدخل كما هو
        $row = \Illuminate\Support\Facades\DB::table('whats_transfers')->where('id', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الحوالة بنجاح.',
            'entity_id' => (int) $entityId,
            'data'    => $row,
        ], 201)
            ->header('X-Action', 'createTransferDirect')
            ->header('X-Entity', (string) $entityId)
            ->header('X-Insert-Id', (string) $id);

    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'error'   => [
                'code'           => 'db_insert_error',
                'driver_message' => $e->getMessage(),
            ],
        ], 422)->header('X-Action', 'createTransferDirect');
    }
}




public function myIncomingTransfers(Request $request, $status = null)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    // ✅ التحقق — أضفنا employee_id + Rule::exists مقيّدة بالكيان والحالة مفعّل
    $validated = $request->validate([
        'limit'             => 'nullable',
        'offset'            => 'nullable|integer|min:0',
        'after_id'          => 'nullable|integer|min:0',
        'date_from'         => 'nullable|date_format:Y-m-d',
        'date_to'           => 'nullable|date_format:Y-m-d',
        'order_by'          => 'nullable|in:id,created_at,amount,status,transfer_type,message_type',
        'order_dir'         => 'nullable|in:asc,desc',
        'transfer_type'     => 'nullable|in:1,2,receipt,deposit',
        'transfer_type_not' => 'nullable|in:1,2,receipt,deposit',

        // 👇 جديد: فلترة بسجلات موظف معيّن
        'employee_id'       => [
            'nullable','integer','min:1',
            \Illuminate\Validation\Rule::exists('entity_employees','id')->where(function($q) use ($entityId) {
                $q->where('entity_id', $entityId)->where('active', true);
            }),
        ],
    ]);

    // منع تمرير النوع والنفي معاً
    if ($request->filled('transfer_type') && $request->filled('transfer_type_not')) {
        return response()->json([
            'success' => false,
            'error' => ['code' => 'type_param_conflict', 'message' => 'استخدم transfer_type أو transfer_type_not وليس كلاهما.']
        ], 422);
    }

    // order_by/dir معًا أو لا شيء
    if (($request->filled('order_by') && !$request->filled('order_dir'))
     || (!$request->filled('order_by') && $request->filled('order_dir'))) {
        return response()->json([
            'success' => false,
            'error' => ['code' => 'order_param_missing', 'message' => 'مرّر order_by و order_dir معًا أو لا تمرّرهما.']
        ], 422);
    }

    // ✅ السماح بالحالة (0/1/2) فقط؛ بدون أي تغيير آخر
    if (!is_null($status) && !in_array((string)$status, ['0','1','2'], true)) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'invalid_status', 'message' => 'الحالة يجب أن تكون 0 أو 1 أو 2 أو تُحذف من الرابط.']
        ], 422);
    }

    // منع التعارض: لا تجمع after_id مع offset
    if ($request->filled('after_id') && $request->filled('offset')) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'offset_with_after', 'message' => 'لا تجمع offset مع after_id.']
        ], 422);
    }

    // تحويل القيم النصية للنوع إلى أرقام
    $mapType = function ($v) {
        if (is_null($v)) return null;
        $v = is_string($v) ? strtolower($v) : $v;
        return match ($v) {
            'receipt', '1', 1 => 1,   // قبض
            'deposit', '2', 2 => 2,   // توريد
            default => null,
        };
    };
    $filterType    = $mapType($request->input('transfer_type'));
    $filterTypeNot = $mapType($request->input('transfer_type_not'));

    // ✅ SELECT مع اسم الموظف (LEFT JOIN)
    $select = [
        'wt.id','wt.entity_id','wt.from_contact','wt.whats_account','wt.amount','wt.rec_name','wt.rec_mobile',
        'wt.sender_name','wt.sender_mobile','wt.target','wt.alt_target','wt.currency','wt.city','wt.note','wt.org_msg','wt.status',
        'wt.transfer_type','wt.message_type','wt.reference_number','wt.employee_id','wt.created_at','wt.updated_at',
        DB::raw("CASE wt.transfer_type WHEN 1 THEN 'قبض' WHEN 2 THEN 'توريد' ELSE '-' END AS transfer_type_name"),
        DB::raw("ee.employee_name AS employee_name"),
    ];

    // ✅ قاعدة الاستعلام الأساسية مع الفلاتر (بدون ترتيب/تصفح)
    $base = DB::table('whats_transfers as wt')
        ->leftJoin('entity_employees as ee', 'ee.id', '=', 'wt.employee_id')
        ->where('wt.entity_id', $entityId)
        ->select($select);

    // الحالة من المسار
    if (!is_null($status)) {
        $base->where('wt.status', (int) $status);
    }

    // النوع مساواة / نفي
    if (!is_null($filterType)) {
        $base->where('wt.transfer_type', $filterType);
    }
    if (!is_null($filterTypeNot)) {
        $base->where(function($qq) use ($filterTypeNot) {
            $qq->whereNull('wt.transfer_type')->orWhere('wt.transfer_type', '!=', $filterTypeNot);
        });
    }

    // التاريخ
    if ($request->filled('date_from')) {
        $base->whereDate('wt.created_at', '>=', $validated['date_from']);
    }
    if ($request->filled('date_to')) {
        $base->whereDate('wt.created_at', '<=', $validated['date_to']);
    }

    // 👇 جديد: فلترة بسجلات موظف معيّن
    if ($request->filled('employee_id')) {
        $base->where('wt.employee_id', (int) $validated['employee_id']);
    }

    // إجمالي المطابق "بعد تطبيق الفلاتر" (وقبل limit/offset)
    $total = (clone $base)->count();

    // ---- من هنا منطق after_id + limit/offset ----
    $q = clone $base;

    $afterId = $request->filled('after_id') ? (int)$validated['after_id'] : null;

    // فحص limit: null = لم يُرسل، رقم = حد، أو "all" = الكل
    $limitRaw = $validated['limit'] ?? null;
    $limit = null; // null = بدون حد (لو أرسل "all" أو ما أرسل limit مع after_id)
    if (!is_null($limitRaw)) {
        if (is_numeric($limitRaw)) {
            $limit = (int) $limitRaw;
            if ($limit < 1 || $limit > 10000) {
                return response()->json([
                    'success' => false,
                    'error'   => ['code' => 'invalid_limit', 'message' => 'limit يجب أن يكون بين 1 و 10000 أو "all".']
                ], 422);
            }
        } else {
            if (is_string($limitRaw) && strtolower($limitRaw) === 'all') {
                $limit = null; // الكل
            } else {
                return response()->json([
                    'success' => false,
                    'error'   => ['code' => 'invalid_limit', 'message' => 'limit إمّا رقم صحيح أو "all".']
                ], 422);
            }
        }
    }

    if (!is_null($afterId)) {
        // “هات ما بعد هذا المعرف”
        $q->where('wt.id', '>', $afterId);
        // ترتيب ثابت لإكمال المؤشر
        $q->orderBy('wt.id', 'asc');
        // limit لو أُرسل (رقم)
        if (!is_null($limit)) {
            $q->limit($limit);
        }
    } else {
        // السلوك القديم (بدون after_id): ترتيب اختياري + offset/limit التقليدية
        if ($request->filled('order_by')) {
            $orderByCol = match ($validated['order_by']) {
                'id'            => 'wt.id',
                'created_at'    => 'wt.created_at',
                'amount'        => 'wt.amount',
                'status'        => 'wt.status',
                'transfer_type' => 'wt.transfer_type',
                'message_type'  => 'wt.message_type',
                default         => 'wt.created_at',
            };
            $q->orderBy($orderByCol, $validated['order_dir']);
        }
        if ($request->filled('offset')) {
            $q->offset((int)$validated['offset']);
        }
        if ($request->filled('limit') && is_numeric($validated['limit'])) {
            $q->limit((int)$validated['limit']);
        }
    }

    $rows = $q->get();

    $offsetSent = $request->filled('offset') ? (int)$validated['offset'] : null;
    $limitSent  = ($request->filled('limit') && is_numeric($validated['limit'])) ? (int)$validated['limit'] : null;

    $hasMore    = null;
    $nextOffset = null;
    if (is_null($afterId) && !is_null($limitSent) && !is_null($offsetSent)) {
        $nextOffset = $offsetSent + $rows->count();
        $hasMore    = $nextOffset < $total;
    }

    $nextAfterId = null;
    $cursorHasMore = null;
    if (!is_null($afterId)) {
        if ($rows->count() > 0) {
            $nextAfterId = $rows->last()->id; // استعملها كـ after_id في الطلب التالي
        }
        // لو limit رقم، نقدر نقدّر هل فيه المزيد
        if (!is_null($limit)) {
            $cursorHasMore = ($rows->count() === $limit);
        } else {
            // limit = null → "all" → رجّعنا الكل، ما في المزيد
            $cursorHasMore = false;
        }
    }

    return response()->json([
        'success'           => true,
        'entity_id'         => $entityId,
        'status_filter'     => is_null($status) ? null : (int)$status,

        'total'             => $total,
        'returned'          => $rows->count(),

        // paging التقليدي (بدون after_id)
        'limit'             => is_null($afterId) ? $limitSent : $limit,
        'offset'            => is_null($afterId) ? $offsetSent : null,
        'has_more'          => is_null($afterId) ? $hasMore    : $cursorHasMore,
        'next_offset'       => is_null($afterId) ? $nextOffset : null,

        // معلومات المؤشر (عند استخدام after_id)
        'after_id_sent'     => $afterId,
        'next_after_id'     => $nextAfterId,

        // 👇 لو تم تمرير employee_id سنعيده للوضوح
        'employee_id_sent'  => $request->input('employee_id'),

        // النتائج — تحوي employee_id و employee_name
        'transfers'         => $rows,
    ], 200);
}




public function updateTransferStrict(Request $request, int $id)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json(['success' => false, 'message' => 'Missing entity context'], 422);
    }

    // ✅ الحقول المسموح تحديثها فقط: status / reference_number / robot_result_message
    $validated = $request->validate([
        'status'               => 'sometimes|integer|in:0,1,2',
        'reference_number'     => 'sometimes|nullable|string|max:191',
        'robot_result_message' => 'sometimes|nullable|string|max:65535', // نص مفتوح (TEXT)
    ]);

    // لازم يجي واحد على الأقل
    if (count($validated) === 0) {
        return response()->json([
            'success' => false,
            'error'   => [
                'code'    => 'nothing_to_update',
                'message' => 'أرسل واحدًا على الأقل من الحقول: status أو reference_number أو robot_result_message.',
            ],
        ], 422);
    }

    // تأكد أن السجل موجود لنفس الكيان
    $exists = DB::table('whats_transfers')
        ->where('id', $id)
        ->where('entity_id', $entityId)
        ->exists();

    if (! $exists) {
        return response()->json([
            'success' => false,
            'error'   => [
                'code'    => 'not_found_or_forbidden',
                'message' => 'الحوالة غير موجودة أو لا تملك صلاحية عليها.',
            ],
        ], 404);
    }

    $update = [];
    if (array_key_exists('status', $validated)) {
        $update['status'] = (int) $validated['status']; // 0/1/2 فقط
    }
    if (array_key_exists('reference_number', $validated)) {
        $update['reference_number'] = $validated['reference_number']; // ممكن null لمسحها
    }
    if (array_key_exists('robot_result_message', $validated)) {
        // السماح بالمسح: null أو نص فارغ => null
        $msg = $validated['robot_result_message'];
        $update['robot_result_message'] = is_string($msg) && trim($msg) === '' ? null : $msg;
    }

    $update['updated_at'] = now();

    try {
        DB::table('whats_transfers')
            ->where('id', $id)
            ->where('entity_id', $entityId)
            ->update($update);

        // رجّع القيم المطلوبة فقط (قراءة سريعة بعد التحديث)
        $row = DB::table('whats_transfers')
            ->select('id', 'status', 'reference_number', 'robot_result_message', 'updated_at')
            ->where('id', $id)
            ->first();

        return response()->json([
            'success'              => true,
            'message'              => 'تم التحديث بنجاح.',
            'id'                   => $row->id,
            'status'               => (int) $row->status,
            'reference_number'     => $row->reference_number,
            'robot_result_message' => $row->robot_result_message,
            'updated_at'           => $row->updated_at,
        ], 200);

    } catch (QueryException $e) {
        return response()->json([
            'success' => false,
            'error'   => [
                'code'           => 'db_update_error',
                'sqlstate'       => $e->errorInfo[0] ?? null,
                'driver_code'    => $e->errorInfo[1] ?? null,
                'driver_message' => $e->errorInfo[2] ?? $e->getMessage(),
            ],
        ], 422);
    }
}


public function deleteTransferStrict(Request $request, int $id)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    // snapshot قبل الحذف
    $row = DB::table('whats_transfers')
        ->where('id', $id)
        ->where('entity_id', $entityId)
        ->first();

    if (!$row) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'not_found_or_forbidden', 'message' => 'الحوالة غير موجودة أو غير تابعة لجهتك.']
        ], 404);
    }

    try {
        DB::table('whats_transfers')
            ->where('id', $id)
            ->where('entity_id', $entityId)
            ->delete();

        return response()->json([
            'success' => true,
            'deleted' => true,
            'data'    => $row, // مفيد لو تريد إظهار ما حُذف
        ], 200);

    } catch (QueryException $e) {
        // كود MySQL FK
        $driverCode = $e->errorInfo[1] ?? null;
        if ($driverCode === 1451) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code'    => 'has_dependents',
                    'message' => 'لا يمكن الحذف لوجود سجلات مرتبطة بهذه الحوالة (قيود علاقات).',
                ],
            ], 409);
        }

        return response()->json([
            'success' => false,
            'error' => [
                'code'    => 'delete_failed',
                'message' => $e->getMessage(),
            ],
        ], 422);
    }
} // 👈 هذا القوس كان ناقص
// ----------------------------------------------------------------

public function logout(Request $request)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // حذف جميع التوكينات (تسجيل خروج من كل الأجهزة)
    $user->tokens()->delete();

    return response()->json(['message' => 'Logged out successfully'], 200);
}



// يجلب أرقام واتس "الخاصة بالمستخدم الحالي" فقط (حسب entity_id من التوكن)
public function listWhatsContacts(Request $request)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    $contactTable = (new \App\Models\Whatsapp\Contact)->getTable();   // مثال: whatsapp_contacts
    $accountTable = (new \App\Models\Accounts\Account)->getTable();   // مثال: ifrs_accounts

    // 🔒 تقييد صارم على كيان المستخدم فقط
    $rows = \Illuminate\Support\Facades\DB::table("$contactTable as c")
        ->leftJoin("$accountTable as a", 'a.id', '=', 'c.account_id')
        ->where('c.entity_id', $entityId)           // ← الأساس
        // ملاحظة: لو جدول contacts ما فيه entity_id عندك، بدّل السطر السابق إلى:
        // ->where('a.entity_id', $entityId)
        ->select([
            // من contacts
            'c.id','c.name','c.mobile','c.currency','c.target','c.transfer_type','c.active',
            'c.account_id','c.created_at','c.updated_at',
            // من accounts المرتبط
            'a.name as account_name','a.code as account_code',
            'a.currency_id as account_currency_id','a.account_type as account_type',
            'a.category_id as account_category_id',
        ])
        ->get();

    return response()->json([
        'success'   => true,
        'entity_id' => $entityId,
        'count'     => $rows->count(),
        'data'      => $rows,
    ], 200);
}



public function storeWhatsContact(Request $request)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // الكيان من التوكن فقط (بدون إدخال من العميل)
    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    // ✅ فقط القيم المطلوبة — بدون افتراضات
    $data = $request->validate([
        'account_id'    => 'required|integer',
        'mobile'        => 'required|string|max:15',
        'name'          => 'required|string|max:191',   // اسم صاحب الصرافة
        'transfer_type' => 'required|in:1,2',           // 1 قبض حوالة، 2 توريد
        'currency'      => 'nullable|string|max:191',
        'target'        => 'nullable|string|max:191',
        'active'        => 'nullable|in:0,1',           // إن أُرسلت تُحفظ كما هي
    ]);

    // تأكيد أن الحساب تابع لنفس الكيان
    $account = IfrsAccount::where('id', $data['account_id'])
        ->where('entity_id', $entityId)
        ->first();

    if (!$account) {
        throw ValidationException::withMessages([
            'account_id' => 'الحساب غير موجود أو غير تابع لجهتك.',
        ]);
    }

    // اسم الجدول من الموديل لتفادي اختلاف التسمية
    $contactTable = (new WhatsContact)->getTable();

    // نبني الحمولة بدون أي قيم افتراضية
    $payload = [
        'entity_id'     => $entityId,
        'account_id'    => $data['account_id'],
        'mobile'        => $data['mobile'],
        'name'          => $data['name'],
        'transfer_type' => (int) $data['transfer_type'],
        'currency'      => $data['currency'] ?? null,
        'target'        => $data['target'] ?? null,
        // لا نضيف active إلا إذا جاءت من العميل
    ];
    if (array_key_exists('active', $data)) {
        $payload['active'] = (int) $data['active'];
    }

    // الإدخال — نعتمد على timestamps الافتراضية للموديل إن كانت مفعّلة
    // لو موديلك لا يحدّث timestamps تلقائياً، أضف created_at/updated_at هنا.
    $newId = DB::table($contactTable)->insertGetId($payload);

    // نرجّع السجل الجديد مع بيانات الحساب المرتبط
    $row = DB::table($contactTable . ' as c')
        ->leftJoin((new IfrsAccount)->getTable() . ' as a', 'a.id', '=', 'c.account_id')
        ->where('c.id', $newId)
        ->select([
            'c.id','c.entity_id','c.account_id','c.name','c.mobile','c.currency','c.target',
            'c.transfer_type','c.active','c.created_at','c.updated_at',
            'a.name as account_name','a.code as account_code','a.currency_id as account_currency_id',
            'a.account_type as account_type','a.category_id as account_category_id',
        ])
        ->first();

    return response()->json([
        'success' => true,
        'data'    => $row,
    ], 201);
}


// تعديل 
public function updateWhatsContact(Request $request, int $id)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // الكيان من التوكن فقط
    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    // نسمح فقط بالحقول التالية، وكلها اختيارية (لا افتراضات)
    $validated = $request->validate([
        'account_id'    => 'sometimes|integer',
        'mobile'        => 'sometimes|string|max:15',
        'name'          => 'sometimes|string|max:191',
        'currency'      => 'sometimes|nullable|string|max:191',
        'target'        => 'sometimes|nullable|string|max:191',
        'transfer_type' => 'sometimes|in:1,2',
        'active'        => 'sometimes|in:0,1',
    ]);

    // إن لم يصل أي حقل → رجّع خطأ واضح
    if (empty($validated)) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'no_fields', 'message' => 'لم يتم إرسال أي حقول للتعديل.']
        ], 422);
    }

    // تأكد أن السجل المطلوب تعديله تابع لنفس الكيان
    $contactTable = (new WhatsContact)->getTable();
    $exists = DB::table($contactTable)
        ->where('id', $id)
        ->where('entity_id', $entityId)
        ->exists();

    if (!$exists) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'not_found_or_forbidden', 'message' => 'السجل غير موجود أو غير تابع لجهتك.']
        ], 404);
    }

    // لو طلب تغيير الحساب، تأكّد أنه لنفس الكيان
    if (array_key_exists('account_id', $validated)) {
        $ok = IfrsAccount::where('id', $validated['account_id'])
            ->where('entity_id', $entityId)
            ->exists();

        if (!$ok) {
            throw ValidationException::withMessages([
                'account_id' => 'الحساب غير موجود أو غير تابع لجهتك.',
            ]);
        }
    }

    $update = $validated;

    // تحويلات بسيطة فقط إن أُرسلت
    if (array_key_exists('transfer_type', $update)) {
        $update['transfer_type'] = (int) $update['transfer_type'];
    }
    if (array_key_exists('active', $update)) {
        $update['active'] = (int) $update['active'];
    }

    // لو موديلك لا يحدّث timestamps تلقائيًا عبر Eloquent، نزود updated_at هنا
    $update['updated_at'] = now();

    DB::table($contactTable)
        ->where('id', $id)
        ->where('entity_id', $entityId)
        ->update($update);

    // رجّع السجل بعد التحديث مع معلومات الحساب المرتبط
    $row = DB::table($contactTable . ' as c')
        ->leftJoin((new IfrsAccount)->getTable() . ' as a', 'a.id', '=', 'c.account_id')
        ->where('c.id', $id)
        ->select([
            'c.id','c.entity_id','c.account_id','c.name','c.mobile','c.currency','c.target',
            'c.transfer_type','c.active','c.created_at','c.updated_at',
            'a.name as account_name','a.code as account_code','a.currency_id as account_currency_id',
            'a.account_type as account_type','a.category_id as account_category_id',
        ])
        ->first();

    return response()->json([
        'success' => true,
        'data'    => $row,
    ], 200);
}


// حذف ارقام الحساب
public function deleteWhatsContact(Request $request, int $id)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // الكيان من التوكن فقط
    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    $contactTable = (new WhatsContact)->getTable();
    $accountTable = (new IfrsAccount)->getTable();

    // نقرأ السجل أولاً (لإرجاعه في الرد بعد الحذف)
    $row = DB::table("$contactTable as c")
        ->leftJoin("$accountTable as a", 'a.id', '=', 'c.account_id')
        ->where('c.id', $id)
        ->where('c.entity_id', $entityId)
        ->select([
            'c.id','c.entity_id','c.account_id','c.name','c.mobile','c.currency','c.target',
            'c.transfer_type','c.active','c.created_at','c.updated_at',
            'a.name as account_name','a.code as account_code','a.currency_id as account_currency_id',
            'a.account_type as account_type','a.category_id as account_category_id',
        ])
        ->first();

    if (!$row) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'not_found_or_forbidden', 'message' => 'السجل غير موجود أو غير تابع لجهتك.']
        ], 404);
    }

    try {
        // حذف فعلي (Hard Delete). إذا كنت تستخدم SoftDeletes في الموديل، استبدله بتحديث deleted_at.
        DB::table($contactTable)
            ->where('id', $id)
            ->where('entity_id', $entityId)
            ->delete();

        return response()->json([
            'success' => true,
            'deleted' => true,
            'data'    => $row,   // snapshot قبل الحذف
        ], 200);

    } catch (QueryException $e) {
        // MySQL FK constraint (لا يمكن حذف سجل له أبناء)
        $driverCode = $e->errorInfo[1] ?? null;
        if ($driverCode === 1451) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code'    => 'has_dependents',
                    'message' => 'لا يمكن الحذف لوجود سجلات مرتبطة بهذا العميل (قيود علاقات).',
                ],
            ], 409);
        }

        return response()->json([
            'success' => false,
            'error' => [
                'code'    => 'delete_failed',
                'message' => $e->getMessage(),
            ],
        ], 422);
    }
}


// يجلب الحسابات "الخاصة بالمستخدم الحالي" فقط (حسب entity_id من التوكن)
public function listAccounts(Request $request)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    $accountTable = (new \App\Models\Accounts\Account)->getTable();   // مثال: ifrs_accounts

    // 🔒 تقييد صارم على كيان المستخدم فقط
    $rows = \Illuminate\Support\Facades\DB::table("$accountTable as a")
        ->where('a.entity_id', $entityId)
        ->select([
            'a.id','a.name','a.code','a.currency_id','a.account_type',
            'a.category_id','a.entity_id','a.created_at','a.updated_at',
        ])
        ->get();

    return response()->json([
        'success'   => true,
        'entity_id' => $entityId,
        'count'     => $rows->count(),
        'data'      => $rows,
    ], 200);
}


public function listCurrenciesApi(Request $request)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

    if (!$entityId) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'missing_entity', 'message' => 'لا يوجد كيان مربوط بالحساب.']
        ], 422);
    }

    $rows = DB::table((new Currency)->getTable())
        ->where('entity_id', $entityId)
        ->orderBy('name')
        ->get(['id','name','currency_code','entity_id']);

    return response()->json(['success'=>true,'count'=>$rows->count(),'data'=>$rows], 200);
}


}
