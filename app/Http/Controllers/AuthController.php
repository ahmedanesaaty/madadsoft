<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use App\Models\Account;
use App\Models\Accounts\Entity;             // ✅ مهم: استيراد موديل الكيان الصحيح
use App\Models\DeviceLicense;
use App\Models\EntityEmployee;
use App\Models\ModuleRequest;
use App\Enums\SystemModule;

// وارد أنك لا تحتاج هذه الآن، لكن إبقائها لا يضر
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use App\Models\Whatsapp\Contact as WhatsContact;
use App\Models\Accounts\Account as IfrsAccount;
use App\Models\Accounts\Currency;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{





    protected function entityIdFromAccount($account): int
    {
        return (int) ($account->current_team_id ?? $account->id);
    }

public function deviceLogin(Request $request)
{
    // ✅ نجعل company_name اختيارياً، ونجمع قواعد التحقق معاً
    $data = $request->validate([
        'company_name'    => ['nullable','string','max:191'], // يُستخدم عند دخول موظف
        'username'        => ['required','string','max:150'], // اسم الشركة أو اسم الموظف
        'password'        => ['required','string'],
        'device_uid'      => ['required','string','max:128'],
        'device_name'     => ['nullable','string','max:255'],
        'hardware_serial' => ['nullable','string','max:255'],
        'machine_id'      => ['nullable','string','max:255'],
    ], [
        'username.required'   => 'ادخل اسم المستخدم.',
        'password.required'   => 'ادخل كلمة المرور.',
        'device_uid.required' => 'ادخل معرف الجهاز.',
    ]);

    $uid = strtoupper(trim($data['device_uid']));
    $now = now();

    /*
     |-------------------------------------------------------------
     | 1) أولوية الشركة أولاً (حتى لو company_name مُرسل)
     |-------------------------------------------------------------
     */
    $account = Account::where('username', trim($data['username']))->first();

    if ($account && Hash::check($data['password'], $account->password)) {
        // دخول شركة
        $license = DeviceLicense::updateOrCreate(
            ['account_id' => $account->id, 'device_uid' => $uid],
            [
                // لا نلمس employee_id هنا (يبقى كما هو أو null)
                'device_name'     => $data['device_name']     ?? null,
                'hardware_serial' => $data['hardware_serial'] ?? null,
                'machine_id'      => $data['machine_id']      ?? null,
                'ip_address'      => $request->ip(),
                'user_agent'      => $request->userAgent(),
            ]
        );

        $isActive = $license->status === 'active'
            && (is_null($license->starts_at) || $license->starts_at <= $now)
            && (is_null($license->ends_at)   || $license->ends_at   >= $now);

        if (! $isActive) {
            return response()->json([
                'success' => false,
                'code'    => 'license_inactive',
                'message' => 'الجهاز غير مرخّص حالياً.',
                'license' => [
                    'status'    => $license->status,
                    'starts_at' => $license->starts_at,
                    'ends_at'   => $license->ends_at,
                ],
            ], 403);
        }

        /*
         |---------------------------------------------------------
         | ✅ بعد التأكد من ترخيص الجهاز → نفحص ترخيص نظام تحويلات الواتساب
         |---------------------------------------------------------
         */
        $entityId  = $this->entityIdFromAccount($account);
        $moduleKey = SystemModule::WHATSAPP_TRANSFERS->value; // غيّر اسم الـ case لو مختلف عندك

        $moduleRow = ModuleRequest::query()
            ->where('entity_id', $entityId)
            ->where('module', $moduleKey)
            ->latest('id')
            ->first();

        $hasActiveModule = $moduleRow
            && $moduleRow->status === 'approved'
            && (is_null($moduleRow->starts_at) || $moduleRow->starts_at <= $now)
            && (is_null($moduleRow->expires_at) || $moduleRow->expires_at >= $now);

        if (! $hasActiveModule) {
            // إن وُجدت ملاحظة من الإدارة نعرضها، وإلا رسالة افتراضية
            $message = $moduleRow && filled($moduleRow->admin_notes)
                ? $moduleRow->admin_notes
                : 'انتهت الفترة التجريبية لنظام تحويلات الواتساب، نرجو مراجعة الشركة لترخيص النظام.';

            return response()->json([
                'success' => false,
                'code'    => 'module_unlicensed',
                'message' => $message,
                'module'  => [
                    'status'     => $moduleRow->status     ?? 'none',
                    'starts_at'  => $moduleRow->starts_at  ?? null,
                    'expires_at' => $moduleRow->expires_at ?? null,
                ],
            ], 403);
        }

        // ✅ تجهيز بيانات الكيان (إن وجدت)
        $entity = Entity::find($entityId);

        // ✅ لو الجهاز مرخّص و النظام مرخّص → رد الشركة مع بيانات الحساب/الكيان
        $token = $account->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,

            'account' => [
                'id'              => $account->id,
                'username'        => $account->username,
                'name'            => $account->name,
                'phone'           => $account->phone,
                'current_team_id' => $account->current_team_id,
            ],

            'entity'  => $entity ? [
                'id'   => $entity->id,
                'name' => $entity->name,
            ] : null,

            'license' => [
                'status'    => $license->status,
                'starts_at' => $license->starts_at,
                'ends_at'   => $license->ends_at,
            ],
        ], 200);
    }

    /*
     |-------------------------------------------------------------
     | 2) إن فشل حساب الشركة وكان company_name مُرسل → نمط موظف
     |-------------------------------------------------------------
     */
    if ($request->filled('company_name')) {
        // جلب الكيان بالاسم (بدون حساسية حالة الأحرف)
        $entity = Entity::whereRaw('LOWER(name) = LOWER(?)', [trim($data['company_name'])])->first();
        if (! $entity) {
            throw ValidationException::withMessages([
                'company_name' => 'اسم الشركة/الكيان غير صحيح.',
            ]);
        }

        if (! $entity->account_id) {
            throw ValidationException::withMessages([
                'company_name' => 'لا يوجد حساب مالك مرتبط بهذا الكيان.',
            ]);
        }

        $ownerAccount = Account::find($entity->account_id);
        if (! $ownerAccount) {
            throw ValidationException::withMessages([
                'company_name' => 'تعذر العثور على حساب مالك الكيان.',
            ]);
        }

        // الموظف داخل هذا الكيان ومُفعل (بحث غير حساس لحالة الأحرف)
        $employee = EntityEmployee::query()
            ->where('entity_id', (int) $entity->id)
            ->whereRaw('LOWER(employee_name) = LOWER(?)', [trim($data['username'])])
            ->where('active', true)
            ->first();

        if (! $employee) {
            return response()->json([
                'success' => false,
                'code'    => 'employee_not_found',
                'message' => 'الموظف غير مُضاف أو غير مُفعّل لدى هذه الشركة.',
            ], 404);
        }

        // كلمة مرور الموظف
        if (! Hash::check($data['password'], (string) $employee->password)) {
            throw ValidationException::withMessages([
                'password' => 'كلمة المرور غير صحيحة.',
            ]);
        }

        // الترخيص تحت حساب الشركة وربطه بالموظف
        $license = DeviceLicense::updateOrCreate(
            ['account_id' => (int) $ownerAccount->id, 'device_uid' => $uid],
            [
                'employee_id'     => (int) $employee->id,
                'device_name'     => $data['device_name']     ?? null,
                'hardware_serial' => $data['hardware_serial'] ?? null,
                'machine_id'      => $data['machine_id']      ?? null,
                'ip_address'      => $request->ip(),
                'user_agent'      => $request->userAgent(),
            ]
        );

        $isActive = $license->status === 'active'
            && (is_null($license->starts_at) || $license->starts_at <= $now)
            && (is_null($license->ends_at)   || $license->ends_at   >= $now);

        if (! $isActive) {
            return response()->json([
                'success'  => false,
                'code'     => 'license_inactive',
                'message'  => 'الجهاز غير مرخّص حالياً.',

                'employee' => [
                    'id'   => $employee->id,
                    'name' => $employee->employee_name,
                ],

                'entity'   => [
                    'id'   => $entity->id,
                    'name' => $entity->name,
                ],

                'license'  => [
                    'status'    => $license->status,
                    'starts_at' => $license->starts_at,
                    'ends_at'   => $license->ends_at,
                ],
            ], 403);
        }

        /*
         |---------------------------------------------------------
         | ✅ بعد ترخيص الجهاز للموظف → نفحص ترخيص نظام تحويلات الواتساب
         |---------------------------------------------------------
         */
        $entityId  = (int) $entity->id;
        $moduleKey = SystemModule::WHATSAPP_TRANSFERS->value; // غيّر اسم الـ case لو مختلف

        $moduleRow = ModuleRequest::query()
            ->where('entity_id', $entityId)
            ->where('module', $moduleKey)
            ->latest('id')
            ->first();

        $hasActiveModule = $moduleRow
            && $moduleRow->status === 'approved'
            && (is_null($moduleRow->starts_at) || $moduleRow->starts_at <= $now)
            && (is_null($moduleRow->expires_at) || $moduleRow->expires_at >= $now);

        if (! $hasActiveModule) {
            $message = $moduleRow && filled($moduleRow->admin_notes)
                ? $moduleRow->admin_notes
                : 'انتهت الفترة التجريبية لنظام تحويلات الواتساب، نرجو مراجعة الشركة لترخيص النظام.';

            return response()->json([
                'success'  => false,
                'code'     => 'module_unlicensed',
                'message'  => $message,

                'employee' => [
                    'id'   => $employee->id,
                    'name' => $employee->employee_name,
                ],

                'entity'   => [
                    'id'   => $entity->id,
                    'name' => $entity->name,
                ],

                'module'   => [
                    'status'     => $moduleRow->status     ?? 'none',
                    'starts_at'  => $moduleRow->starts_at  ?? null,
                    'expires_at' => $moduleRow->expires_at ?? null,
                ],
            ], 403);
        }

        // ✅ لو كل شيء تمام → نرجع رد خفيف فيه الموظف + الشركة + الكيان + الترخيص
        $token = $employee->createToken('device:' . $license->device_uid)->plainTextToken;

        return response()->json([
            'success'  => true,
            'token'    => $token,

            'employee' => [
                'id'   => $employee->id,
                'name' => $employee->employee_name,
            ],

            'account'  => [
                'id'              => $ownerAccount->id,
                'username'        => $ownerAccount->username,
                'name'            => $ownerAccount->name,
                'phone'           => $ownerAccount->phone,
                'current_team_id' => $ownerAccount->current_team_id,
            ],

            'entity'   => [
                'id'   => $entity->id,
                'name' => $entity->name,
            ],

            'license'  => [
                'status'    => $license->status,
                'starts_at' => $license->starts_at,
                'ends_at'   => $license->ends_at,
            ],
        ], 200);
    }

    /*
     |-------------------------------------------------------------
     | 3) لا شركة ناجحة ولا company_name → طلب غير صالح
     |-------------------------------------------------------------
     */
    throw ValidationException::withMessages([
        'username'      => 'اسم المستخدم غير صحيح.',
        'company_name'  => 'إذا كان هذا دخول موظف، أرسل company_name.',
    ]);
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
    // توكن عادي فقط (Sanctum): يجب أن يكون المستخدم مُصادَقًا
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401)
            ->header('X-Action', 'createTransferDirect');
    }

    // تحديد الكيان من حساب التوكن (نفس منطقك في الدوال الأخرى)
    $entityId = $user->entity_id
        ?? optional($user->entity)->id
        ?? optional($user->currentTeam)->id
        ?? ($user->current_team_id ?? null);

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
        'employee_id', // حفظ الموظف الذي سجّل الحوالة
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

    // employee_id (نحتفظ به كما أرسل، ونحوّله لعدد صحيح إن كان رقمًا)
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
            'success'   => true,
            'message'   => 'تم إنشاء الحوالة بنجاح.',
            'entity_id' => (int) $entityId,
            'data'      => $row,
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

    // 🔒 قفل خفيف لكل توكن لتفادي الضغط المتزامن (1s) — صامت عند التعذر
    $lockKey = 'wt:lock:' . (int)($user->id ?? 0);
    if (!Cache::add($lockKey, 1, now()->addSeconds(1))) {
        // صامت: لا نُرجع رسالة ولا JSON — فقط 204 No Content
        return response('', 204);
    }
    // ملاحظة: القفل ينتهي تلقائياً بعد 1 ثانية، لذلك لا نحتاج تحرير صريح.

    // --- تحديد الكيان ---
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

    // --- هل التوكن لموظف؟ ---
    $isEmployeeToken = ($user instanceof \App\Models\EntityEmployee)
        || (method_exists($user, 'getTable') && $user->getTable() === 'entity_employees');

    // --- التحقق من المدخلات (بدون تشديد إضافي) ---
    $validated = $request->validate([
        'limit'             => 'nullable',
        'offset'            => 'nullable|integer|min:0',
        'after_id'          => 'nullable|integer|min:0',
        'date_from'         => 'nullable|date_format:Y-m-d',
        'date_to'           => 'nullable|date_format:Y-m-d',
        'order_by'          => 'nullable|in:id,created_at,amount,status,transfer_type,message_type',
        'order_dir'         => 'nullable|in:asc,desc',
        'transfer_type'     => 'nullable', // نُحوّله لاحقًا
        'transfer_type_not' => 'nullable', // نُحوّله لاحقًا
        'employee_id'       => 'nullable|integer|min:1',
        'with_total'        => 'nullable|boolean',
        'message_type'      => 'nullable', // جديد
    ]);

    if ($request->filled('transfer_type') && $request->filled('transfer_type_not')) {
        return response()->json([
            'success' => false,
            'error' => ['code' => 'type_param_conflict', 'message' => 'استخدم transfer_type أو transfer_type_not وليس كلاهما.']
        ], 422);
    }
    if (($request->filled('order_by') && !$request->filled('order_dir'))
     || (!$request->filled('order_by') && $request->filled('order_dir'))) {
        return response()->json([
            'success' => false,
            'error' => ['code' => 'order_param_missing', 'message' => 'مرّر order_by و order_dir معًا أو لا تمرّرهما.']
        ], 422);
    }
    if (!is_null($status) && !in_array((string)$status, ['0','1','2'], true)) {
        return response()->json([
            'success' => false,
            'error'   => ['code' => 'invalid_status', 'message' => 'الحالة يجب أن تكون 0 أو 1 أو 2 أو تُحذف من الرابط.']
        ], 422);
    }

    // --- تحويل نوع التحويل ---
    $mapType = function ($v) {
        if (is_null($v)) return null;
        $v = is_string($v) ? strtolower(trim($v)) : $v;
        return match ($v) {
            'receipt', '1', 1 => 1,
            'deposit', '2', 2 => 2,
            default => null,
        };
    };
    $filterType    = $mapType($request->input('transfer_type'));
    $filterTypeNot = $mapType($request->input('transfer_type_not'));

    // --- تحويل نوع الإرسال (message_type) ---
    $mapMsgType = function ($v) {
        if (is_null($v)) return null;
        $v = is_string($v) ? strtolower(trim($v)) : $v;
        return match ($v) {
            'whatsapp', '1', 1 => 1,
            'android',  '2', 2 => 2,
            'windows',  '3', 3 => 3,
            default => null,
        };
    };
    $filterMsgType = $mapMsgType($request->input('message_type')); // جديد

    // --- حدود التاريخ (بدون whereDate) ---
    $from = $request->input('date_from');
    $to   = $request->input('date_to');
    $toEx = $to ? \Carbon\Carbon::parse($to)->addDay()->toDateString() : null;

    // --- منطق الموظفين (كما طلبت) ---
    $allEmployeesRequested = $request->query->has('allemployees'); // يدعم ?allemployees بدون قيمة
    // نطاق الموظف للـ ETag/Scope
    $employeeScope = $isEmployeeToken
        ? (int)$user->id
        : ($request->filled('employee_id')
            ? (int)$validated['employee_id']
            : ($allEmployeesRequested ? -1 : 0)); // -1 = كل الموظفين، 0 = بدون موظف

    // --- مفتاح كاش لنطاق الطلب (ETag) ---
    $scopeArr = [
        'e'   => (int)$entityId,
        'st'  => is_null($status) ? null : (int)$status,
        'tt'  => is_null($filterType) ? null : (int)$filterType,
        'ttn' => is_null($filterTypeNot) ? null : (int)$filterTypeNot,
        'mt'  => is_null($filterMsgType) ? null : (int)$filterMsgType, // جديد
        'emp' => $employeeScope,
        'df'  => $from ?: '-',
        'dt'  => $to   ?: '-',
    ];
    $scopeKey = 'wt:last:' . sha1(json_encode($scopeArr));

    // --- آخر ID من الكاش (File) وإلا نحسبه من DB مرّة ونحفظه 2s ---
    $lastId = Cache::get($scopeKey);
    if ($lastId === null) {
        $scopeQ = DB::table('whats_transfers as wt')->where('wt.entity_id', $entityId);
        if (!is_null($status))            $scopeQ->where('wt.status', (int)$status);
        if (!is_null($filterType))        $scopeQ->where('wt.transfer_type', $filterType);
        if (!is_null($filterTypeNot)) {
            $scopeQ->where(function($qq) use ($filterTypeNot) {
                $qq->whereNull('wt.transfer_type')->orWhere('wt.transfer_type', '!=', $filterTypeNot);
            });
        }
        if (!is_null($filterMsgType))     $scopeQ->where('wt.message_type', $filterMsgType); // جديد

        // 📌 موظف: سجلاته فقط — مدير:
        //    - employee_id=ID ⇒ هذا الموظف
        //    - ?allemployees ⇒ كل الموظفين (NOT NULL)
        //    - بدون شيء ⇒ فقط بدون موظف (NULL)
        if ($isEmployeeToken) {
            $scopeQ->where('wt.employee_id', (int)$user->id);
        } else {
            if ($request->filled('employee_id')) {
                $scopeQ->where('wt.employee_id', (int)$validated['employee_id']);
            } elseif ($allEmployeesRequested) {
                $scopeQ->whereNotNull('wt.employee_id');
            } else {
                $scopeQ->whereNull('wt.employee_id');
            }
        }

        if ($from) $scopeQ->where('wt.created_at', '>=', $from);
        if ($toEx) $scopeQ->where('wt.created_at', '<',  $toEx);

        $lastId = (int) ((clone $scopeQ)->max('wt.id') ?? 0);
        Cache::put($scopeKey, $lastId, now()->addSeconds(2)); // TTL صغير
    }

    $etag = 'W/"t3-'.$scopeKey.'-'.$lastId.'"';
    $ifNoneMatch = $request->headers->get('If-None-Match');
    $afterId = $request->filled('after_id') ? (int)$validated['after_id'] : null;

    // === Fast-Path: لا جديد => 204 أو 304 (خفيف جدًا)
    if (!is_null($afterId) && $lastId <= $afterId) {
        return response('', 204)
            ->header('ETag', $etag)
            ->header('Cache-Control','private, no-cache')
            ->header('Vary','Authorization')
            ->header('X-Last-Id', (string)$lastId);
    }
    if (is_null($afterId) && $ifNoneMatch === $etag) {
        return response('', 304)
            ->header('ETag', $etag)
            ->header('Cache-Control','private, no-cache')
            ->header('Vary','Authorization')
            ->header('X-Last-Id', (string)$lastId);
    }

    // --- SELECT الفعلي (عند وجود جديد فقط) ---
    $select = [
        'wt.id','wt.entity_id','wt.from_contact','wt.whats_account','wt.amount','wt.rec_name','wt.rec_mobile',
        'wt.sender_name','wt.sender_mobile','wt.target','wt.alt_target','wt.currency','wt.city','wt.note','wt.org_msg','wt.status',
        'wt.transfer_type','wt.message_type','wt.created_at','wt.updated_at',
        'wt.employee_id',
        DB::raw("CASE wt.transfer_type WHEN 1 THEN N'قبض' WHEN 2 THEN N'توريد' ELSE N'-' END AS transfer_type_name"),
        'ee.employee_name as employee_name',
    ];

    $q = DB::table('whats_transfers as wt')
        ->leftJoin('entity_employees as ee', function ($join) use ($entityId) {
            $join->on('ee.id', '=', 'wt.employee_id')->where('ee.entity_id', '=', $entityId);
        })
        ->where('wt.entity_id', $entityId)
        ->select($select);

    if (!is_null($status))            $q->where('wt.status', (int)$status);
    if (!is_null($filterType))        $q->where('wt.transfer_type', $filterType);
    if (!is_null($filterTypeNot)) {
        $q->where(function($qq) use ($filterTypeNot) {
            $qq->whereNull('wt.transfer_type')->orWhere('wt.transfer_type', '!=', $filterTypeNot);
        });
    }
    if (!is_null($filterMsgType))     $q->where('wt.message_type', $filterMsgType); // جديد

    // 📌 نفس منطق النطاق: موظف يرى نفسه فقط، مدير:
    // employee_id=ID ⇒ ذلك الموظف
    // ?allemployees ⇒ كل موظف (NOT NULL)
    // لا شيء ⇒ بدون موظف (NULL)
    if ($isEmployeeToken) {
        $q->where('wt.employee_id', (int)$user->id);
    } else {
        if ($request->filled('employee_id')) {
            $q->where('wt.employee_id', (int)$validated['employee_id']);
        } elseif ($allEmployeesRequested) {
            $q->whereNotNull('wt.employee_id');
        } else {
            $q->whereNull('wt.employee_id');
        }
    }

    if ($from) $q->where('wt.created_at', '>=', $from);
    if ($toEx) $q->where('wt.created_at', '<',  $toEx);

    // حد أقصى (≤ 200)
    $limit = 200;
    if ($request->filled('limit') && is_numeric($validated['limit'])) {
        $limit = max(1, min(200, (int)$validated['limit']));
    }

    if (!is_null($afterId)) {
        $q->where('wt.id', '>', $afterId)->orderBy('wt.id', 'asc')->limit($limit);
        $total = null; // لا COUNT في وضع الاستطلاع
    } else {
        if ($request->filled('order_by')) $q->orderBy($validated['order_by'], $validated['order_dir']);
        else $q->orderBy('wt.id', 'desc');
        if ($request->filled('offset')) $q->offset((int)$validated['offset']);
        $q->limit($limit);

        $total = $request->boolean('with_total') ? DB::table('whats_transfers as wt')
            ->where('wt.entity_id', $entityId)
            ->when(!is_null($status), fn($qq)=>$qq->where('wt.status', (int)$status))
            ->when(!is_null($filterType), fn($qq)=>$qq->where('wt.transfer_type', $filterType))
            ->when(!is_null($filterTypeNot), fn($qq)=>$qq->where(function($qq2) use ($filterTypeNot){
                $qq2->whereNull('wt.transfer_type')->orWhere('wt.transfer_type','!=',$filterTypeNot);
            }))
            ->when(!is_null($filterMsgType), fn($qq)=>$qq->where('wt.message_type', $filterMsgType)) // جديد
            ->when($isEmployeeToken, fn($qq)=>$qq->where('wt.employee_id', (int)$user->id))
            ->when(!$isEmployeeToken && $request->filled('employee_id'), fn($qq)=>$qq->where('wt.employee_id', (int)$validated['employee_id']))
            ->when(!$isEmployeeToken && !$request->filled('employee_id') && $allEmployeesRequested, fn($qq)=>$qq->whereNotNull('wt.employee_id'))
            ->when(!$isEmployeeToken && !$request->filled('employee_id') && !$allEmployeesRequested, fn($qq)=>$qq->whereNull('wt.employee_id'))
            ->when($from, fn($qq)=>$qq->where('wt.created_at','>=',$from))
            ->when($toEx, fn($qq)=>$qq->where('wt.created_at','<',$toEx))
            ->count() : null;
    }

    $rows = $q->get()->map(function ($r) {
        $r->employee = is_null($r->employee_id) ? null : ['id' => (int)$r->employee_id, 'name' => (string)$r->employee_name];
        unset($r->employee_name);
        return $r;
    });

    $nextAfterId = null;
    $cursorHasMore = null;
    if (!is_null($afterId)) {
        if ($rows->count() > 0) $nextAfterId = $rows->last()->id;
        $cursorHasMore = ($rows->count() === $limit);
    }

    $offsetSent = $request->filled('offset') ? (int)$validated['offset'] : null;

    return response()->json([
        'success'       => true,
        'entity_id'     => (int)$entityId,
        'status_filter' => is_null($status) ? null : (int)$status,
        'total'         => $total,
        'returned'      => $rows->count(),
        'limit'         => $limit,
        'offset'        => is_null($afterId) ? $offsetSent : null,
        'has_more'      => !is_null($afterId) ? $cursorHasMore : null,
        'next_after_id' => !is_null($afterId) ? $nextAfterId  : null,
        'after_id_sent' => $afterId,
        'transfers'     => $rows,
        'last_id'       => $lastId,
    ], 200)
    ->header('ETag', $etag)
    ->header('Cache-Control','private, no-cache')
    ->header('Vary','Authorization')
    ->header('X-Last-Id', (string)$lastId)
    ->header('X-Employee-Scoped', $isEmployeeToken ? 'true' : 'false');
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

    // لا نضيف reply_enabled للـ validation؛ يبقى مُستقل للتحكم بالسلوك فقط
    $validated = $request->validate([
        'status'               => 'sometimes|integer|in:0,1,2',
        'reference_number'     => 'sometimes|nullable|string|max:191',
        'robot_result_message' => 'sometimes|nullable|string|max:65535',
    ]);

    if (count($validated) === 0) {
        return response()->json([
            'success' => false,
            'error'   => [
                'code'    => 'nothing_to_update',
                'message' => 'أرسل واحدًا على الأقل من الحقول: status أو reference_number أو robot_result_message.',
            ],
        ], 422);
    }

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
        $update['status'] = (int) $validated['status'];
    }
    if (array_key_exists('reference_number', $validated)) {
        $update['reference_number'] = $validated['reference_number'];
    }
    if (array_key_exists('robot_result_message', $validated)) {
        $msg = $validated['robot_result_message'];
        $update['robot_result_message'] = is_string($msg) && trim($msg) === '' ? null : $msg;
    }
    $update['updated_at'] = now();

    try {
        DB::table('whats_transfers')
            ->where('id', $id)
            ->where('entity_id', $entityId)
            ->update($update);

        // قراءة بعد التحديث (مطلوب لمزامنة SMS)
        $row = DB::table('whats_transfers')
            ->select(
                'id',
                'entity_id',
                'whats_account',
                'status',
                'reference_number',
                'robot_result_message',
                'updated_at',
                'message_type'
            )
            ->where('id', $id)
            ->where('entity_id', $entityId)
            ->first();

        if (! $row) {
            return response()->json([
                'success' => false,
                'error'   => [
                    'code'    => 'not_found_after_update',
                    'message' => 'تعذر قراءة الحوالة بعد التحديث.',
                ],
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        |  ⭐⭐⭐  مــــــزامــــــنــــــة sms_messages (سطر جديد لكل حوالة SMS) ⭐⭐⭐
        |--------------------------------------------------------------------------
        |
        | - تضيف سطر جديد في sms_messages لكل حوالة نصية يتم تعديلها بالشروط:
        |   * message_type = 2  (رسالة نصية / أندرويد)
        |   * status = 1 أو 2
        |   * robot_result_message فيها نص
        |   * reply_enabled = true في الطلب
        |   * whats_account فيه رقم
        |
        |  🚫 لا تعمل updateOrInsert
        |  ✅ فقط insert → بحيث أي حوالة id مختلف = سطر جديد في sms_messages
        */
        try {
            $sender  = trim((string)($row->whats_account ?? ''));
            $message = trim((string)($row->robot_result_message ?? ''));
            $status  = (int) $row->status;
            $msgType = (int) $row->message_type;

            $replyEnabled = $request->has('reply_enabled') &&
                            filter_var($request->input('reply_enabled'), FILTER_VALIDATE_BOOLEAN);

            if (
                $msgType === 2 &&                // فقط الحوالات النصية
                $replyEnabled &&                 // تفعيل الرد من التطبيق
                $sender !== '' &&                // رقم الحساب موجود
                $message !== '' &&               // نص الرسالة موجود
                in_array($status, [1, 2], true)  // تمت مراجعته أو مرفوض
            ) {
                DB::table('sms_messages')->insert([
                    'entity_id'        => (int) $row->entity_id,
                    'sender_number'    => $sender,
                    'original_message' => $message,
                    'active'           => true,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            }
        } catch (\Throwable $e) {
            \Log::error('SMS_SYNC_ERROR', ['err' => $e->getMessage()]);
        }
        // ---------------------------------------------------------------------

        // ================== الرد التلقائي (اختياري وخفيف) ==================
        $autoReply = null;
        $replyDecision = 'disabled';
        $doReply = $request->has('reply_enabled') && filter_var($request->input('reply_enabled'), FILTER_VALIDATE_BOOLEAN);

        if ($doReply) {
            $replyDecision = 'attempt';
            // قراءة الحقول اللازمة فقط
            $meta = DB::table('whats_transfers')
                ->select('entity_id','chat_id','quoted_id')
                ->where('id', $id)
                ->where('entity_id', $entityId)
                ->first();

            $replyText = $request->input('robot_result_message', $row->robot_result_message);

            // تحقق سريع بدون اتصالات خارجية إذا تنقص بيانات
            $missing = [];
            if (!$meta || empty($meta->chat_id))   $missing[] = 'chat_id';
            if (!$meta || empty($meta->quoted_id)) $missing[] = 'quoted_id';
            if (!is_string($replyText) || trim($replyText) === '') $missing[] = 'robot_result_message';

            if (!empty($missing)) {
                $replyDecision = 'skipped_missing_fields';
                $autoReply = [
                    'ok'      => false,
                    'reason'  => 'missing_fields',
                    'missing' => $missing,
                ];
            } else {
                // إرسال فعلي فقط عند اكتمال المتطلبات
                $autoReply = $this->sendAutoReplyViaRelayJWT(
                    request: $request,
                    entityId: (int) $meta->entity_id,
                    userId: (int) ($user->id ?? 0),
                    chatId: (string) $meta->chat_id,
                    quotedId: (string) $meta->quoted_id,
                    text: (string) $replyText
                );
                $replyDecision = ($autoReply['ok'] ?? false) ? 'sent_success' : 'sent_failed';
            }
        }

        $messageText = 'تم التحديث بنجاح.';
        if ($replyDecision === 'skipped_missing_fields') {
            $messageText = 'تم التحديث بنجاح، ولم يتم إرسال رد لأن معرفات الرسالة غير مكتملة (chat_id / quoted_id / robot_result_message).';
        } elseif ($replyDecision === 'sent_failed') {
            $messageText = 'تم التحديث بنجاح، لكن فشل إرسال الرد إلى المزود.';
        }

        $resp = [
            'success'              => true,
            'message'              => $messageText,
            'id'                   => $row->id,
            'status'               => (int) $row->status,
            'reference_number'     => $row->reference_number,
            'robot_result_message' => $row->robot_result_message,
            'updated_at'           => $row->updated_at,
        ];

        if ($doReply) {
            $resp['reply_decision'] = $replyDecision; // disabled/attempt/skipped_missing_fields/sent_success/sent_failed
            $resp['auto_reply']     = $autoReply;     // تفاصيل الإرسال أو سبب التخطي
        }

        return response()->json($resp, 200);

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




private function sendAutoReplyViaRelayJWT(Request $request, int $entityId, int $userId, string $chatId, string $quotedId, string $text): array
{
    $prov    = new \App\Services\WhatsProvider();
    $session = $prov->sessionName($entityId, $userId);
    $jwt     = $prov->token($userId, $entityId, $session);

    $payload = [
        'session_name' => $session,
        'chat_id'      => $chatId,
        'quoted_id'    => $quotedId,
        'text'         => $text,
    ];

    $relayUrl = url('/api/reply');

    try {
        $res = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization'             => 'Bearer ' . $jwt,
                'X-Provider-Authorization'  => 'Bearer ' . $jwt,
                'Accept'                    => 'application/json',
                'Content-Type'              => 'application/json',
            ])
            ->timeout($prov->timeout)
            ->post($relayUrl, $payload);

        return [
            'ok'     => $res->successful(),
            'status' => $res->status(),
            'body'   => json_decode($res->body(), true) ?? $res->body(),
        ];
    } catch (\Throwable $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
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
            'data'    => $row, 
        ], 200);

    } catch (QueryException $e) {
    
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
} 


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





}
