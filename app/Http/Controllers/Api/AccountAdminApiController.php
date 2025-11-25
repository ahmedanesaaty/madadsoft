<?php

namespace App\Http\Controllers\Api;

use App\Enums\SystemModule;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Accounts\Entity;
use App\Models\ModuleRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AccountAdminApiController extends Controller
{
    /* ---------------------- أدوات استجابة موحدة ---------------------- */

    private function ok(string $message, $data = null, int $status = 200, array $extra = [])
    {
        $base = [
            'success' => true,
            'message' => $message,
        ];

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

    /* ---------------------- Helpers من نافذة Filament ---------------------- */

    /** يولّد رمز OTP إذا لم يوجد (بدون تفعيل) */
    protected function ensureOtpCode(Account $acc): void
    {
        if (! filled($acc->otp_code)) {
            $acc->otp_code = (string) random_int(100000, 999999);
            $acc->save();
        }
    }

    /**
     * يربط الحساب بكيان (إن لم يكن مربوطًا) ويضبط:
     * - entity_id في الحساب
     * - سطر في team_user (إن وجد الجدول)
     * - current_team_id في الحساب (إن وجد العمود)
     */
    protected function ensureEntityBinding(Account $acc, string $entityName): Entity
    {
        return DB::transaction(function () use ($acc, $entityName) {
            $entity = Entity::query()
                ->withoutGlobalScopes()
                ->firstOrCreate(
                    ['name' => $entityName],
                    []
                );

            if ((int) ($acc->entity_id ?? 0) !== (int) $entity->id) {
                $acc->entity_id = $entity->id;
                $acc->save();
            }

            // ربط في جدول team_user إن وجد
            if (Schema::hasTable('team_user')) {
                DB::table('team_user')->updateOrInsert(
                    [
                        'account_id' => $acc->id,
                        'entity_id'  => $entity->id,
                    ],
                    []
                );
            }

            // current_team_id إن وجد العمود
            if (Schema::hasColumn($acc->getTable(), 'current_team_id')) {
                if ((int) ($acc->current_team_id ?? 0) !== (int) $entity->id) {
                    $acc->forceFill(['current_team_id' => $entity->id])->saveQuietly();
                }
            }

            return $entity;
        });
    }

    /**
     * تجهيز الحساب:
     * - توليد OTP
     * - إنشاء/ربط كيان بالاسم
     */
    protected function onboardAccount(Account $acc, ?string $entityName = null): void
    {
        $name = trim((string) ($entityName ?: ($acc->name ?: $acc->username ?: $acc->phone)));

        $this->ensureOtpCode($acc);
        $this->ensureEntityBinding($acc, $name);
    }

    /**
     * حذف حساب + حذف الكيان إن أصبح بلا حسابات
     */
    protected function deleteAccountAndEntity(Account $record): void
    {
        DB::transaction(function () use ($record) {
            $entityId = (int) $record->entity_id;

            if (method_exists($record, 'forceDelete')) {
                $record->forceDelete();
            } else {
                $record->delete();
            }

            if ($entityId) {
                $hasOther = Account::query()
                    ->withoutGlobalScopes()
                    ->where('entity_id', $entityId)
                    ->exists();

                if (! $hasOther) {
                    $entity = Entity::query()
                        ->withoutGlobalScopes()
                        ->find($entityId);

                    if ($entity) {
                        if (method_exists($entity, 'forceDelete')) {
                            $entity->forceDelete();
                        } else {
                            $entity->delete();
                        }
                    }
                }
            }
        });
    }

    /* =====================================================================
     * 1) جلب قائمة الحسابات (الشركات)
     * ===================================================================== */
    public function index(Request $request)
    {
        $limit  = (int) ($request->integer('limit') ?: 50);
        $offset = (int) ($request->integer('offset') ?: 0);

        $limit = max(1, min($limit, 200));

        $query = Account::query()
            ->withoutGlobalScopes()
            ->with(['entity']);

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $total = (clone $query)->count();

        $rows = $query
            ->orderByDesc('id')
            ->offset($offset)
            ->limit($limit)
            ->get();

        $data = $rows->map(function (Account $acc) {
            return [
                'id'               => $acc->id,
                'name'             => $acc->name,
                'phone'            => $acc->phone,
                'username'         => $acc->username,
                'otp_code'         => $acc->otp_code,
                'otp_activated_at' => $acc->otp_activated_at,
                'entity'           => $acc->entity ? [
                    'id'   => $acc->entity->id,
                    'name' => $acc->entity->name,
                ] : null,
                'created_at'       => $acc->created_at,
            ];
        })->values();

        return $this->ok('تم الجلب بنجاح.', [
            'total'   => $total,
            'records' => $data,
        ]);
    }

    /* =====================================================================
     * 2) إنشاء حساب + كيان (نفس "إضافة + تجهيز كامل")
     * ===================================================================== */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => ['nullable', 'string', 'max:191'],
            'phone'         => ['required', 'string', 'size:9',
                Rule::unique('accounts', 'phone'),
                Rule::unique('accounts', 'username'),
            ],
            'password'      => ['required', 'string', 'min:6', 'max:50', 'confirmed'],
            'entity_name'   => ['nullable', 'string', 'max:191'],
        ], [
            'phone.required'   => 'ادخل رقم الهاتف.',
            'phone.size'       => 'رقم الهاتف يجب أن يكون 9 أرقام.',
            'phone.unique'     => 'رقم الهاتف/اسم المستخدم مستخدم مسبقاً.',
            'password.required'=> 'ادخل كلمة المرور.',
            'password.min'     => 'كلمة المرور قصيرة.',
            'password.confirmed'=> 'تأكيد كلمة المرور غير مطابق.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        try {
            $acc = null;

            DB::transaction(function () use (&$acc, $v) {
                $acc = Account::create([
                    'type'      => 'admin',
                    'entity_id' => null,
                    'name'      => $v['name'] ?: $v['phone'],
                    'username'  => $v['phone'],
                    'phone'     => $v['phone'],
                    'password'  => Hash::make($v['password']),
                ]);

                $entityName = trim((string) ($v['entity_name'] ?? ''));
                $this->onboardAccount($acc, $entityName !== '' ? $entityName : null);
            });

            $acc->refresh()->load('entity');

            return $this->ok('تم إنشاء الحساب وتجهيزه بالكامل.', [
                'id'       => $acc->id,
                'name'     => $acc->name,
                'phone'    => $acc->phone,
                'username' => $acc->username,
                'entity'   => $acc->entity ? [
                    'id'   => $acc->entity->id,
                    'name' => $acc->entity->name,
                ] : null,
            ], 201);

        } catch (QueryException $e) {
            return $this->fail('db_insert_error', 'تعذر حفظ الحساب في قاعدة البيانات.', 422, [
                'sqlstate'       => $e->errorInfo[0] ?? null,
                'driver_code'    => $e->errorInfo[1] ?? null,
                'driver_message' => $e->errorInfo[2] ?? $e->getMessage(),
            ]);
        }
    }

    /* =====================================================================
     * 3) عرض حساب واحد
     * ===================================================================== */
    public function show(Request $request, int $id)
    {
        $acc = Account::query()
            ->withoutGlobalScopes()
            ->with('entity')
            ->find($id);

        if (! $acc) {
            return $this->fail('not_found', 'الحساب غير موجود.', 404);
        }

        return $this->ok('تم الجلب بنجاح.', [
            'id'               => $acc->id,
            'name'             => $acc->name,
            'phone'            => $acc->phone,
            'username'         => $acc->username,
            'otp_code'         => $acc->otp_code,
            'otp_activated_at' => $acc->otp_activated_at,
            'entity'           => $acc->entity ? [
                'id'   => $acc->entity->id,
                'name' => $acc->entity->name,
            ] : null,
            'created_at'       => $acc->created_at,
        ]);
    }

    /* =====================================================================
     * 4) تعديل بسيط لبيانات الحساب (الاسم / الهاتف / اسم الكيان)
     * ===================================================================== */
    public function update(Request $request, int $id)
    {
        $acc = Account::query()
            ->withoutGlobalScopes()
            ->find($id);

        if (! $acc) {
            return $this->fail('not_found', 'الحساب غير موجود.', 404);
        }

        $validator = Validator::make($request->all(), [
            'name'        => ['sometimes', 'nullable', 'string', 'max:191'],
            'phone'       => ['sometimes', 'required', 'string', 'size:9',
                Rule::unique('accounts', 'phone')->ignore($acc->id),
                Rule::unique('accounts', 'username')->ignore($acc->id),
            ],
            'entity_name' => ['sometimes', 'nullable', 'string', 'max:191'],
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        DB::transaction(function () use (&$acc, $v) {
            if (array_key_exists('name', $v)) {
                $acc->name = $v['name'] ?: $acc->name;
            }

            if (array_key_exists('phone', $v)) {
                $acc->phone    = $v['phone'];
                $acc->username = $v['phone'];
            }

            $acc->save();

            if (array_key_exists('entity_name', $v) && $v['entity_name']) {
                $this->ensureEntityBinding($acc, trim((string) $v['entity_name']));
                $acc->refresh();
            }
        });

        $acc->refresh()->load('entity');

        return $this->ok('تم تحديث الحساب بنجاح.', [
            'id'       => $acc->id,
            'name'     => $acc->name,
            'phone'    => $acc->phone,
            'username' => $acc->username,
            'entity'   => $acc->entity ? [
                'id'   => $acc->entity->id,
                'name' => $acc->entity->name,
            ] : null,
        ]);
    }

    /* =====================================================================
     * 5) ربط/إنشاء كيان للحساب (مثل زر "ربط مستخدم بكيان")
     * ===================================================================== */
    public function linkEntity(Request $request, int $id)
    {
        $acc = Account::query()
            ->withoutGlobalScopes()
            ->find($id);

        if (! $acc) {
            return $this->fail('not_found', 'الحساب غير موجود.', 404);
        }

        $validator = Validator::make($request->all(), [
            'entity_name' => ['required', 'string', 'max:191'],
        ], [
            'entity_name.required' => 'ادخل اسم الكيان/الشركة.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        $entity = $this->ensureEntityBinding($acc, trim((string) $v['entity_name']));

        return $this->ok('تم ربط الحساب بالكيان بنجاح.', [
            'account_id' => $acc->id,
            'entity'     => [
                'id'   => $entity->id,
                'name' => $entity->name,
            ],
        ]);
    }

    /* =====================================================================
     * 6) تغيير كلمة المرور (مثل زر ChangePassword)
     * ===================================================================== */
    public function changePassword(Request $request, int $id)
    {
        $acc = Account::query()
            ->withoutGlobalScopes()
            ->find($id);

        if (! $acc) {
            return $this->fail('not_found', 'الحساب غير موجود.', 404);
        }

        $validator = Validator::make($request->all(), [
            'new_password'      => ['required', 'string', 'min:6', 'max:50', 'confirmed'],
        ], [
            'new_password.required'  => 'ادخل كلمة المرور الجديدة.',
            'new_password.min'       => 'كلمة المرور قصيرة.',
            'new_password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        DB::transaction(function () use ($acc, $v) {
            $acc->forceFill([
                'password' => Hash::make($v['new_password']),
            ])->save();
        });

        return $this->ok('تم تحديث كلمة المرور بنجاح.');
    }

    /* =====================================================================
     * 7) طلب نظام (Module) للكيان المرتبط بالحساب
     * ===================================================================== */
    public function requestModule(Request $request, int $id)
    {
        $acc = Account::query()
            ->withoutGlobalScopes()
            ->with('entity')
            ->find($id);

        if (! $acc) {
            return $this->fail('not_found', 'الحساب غير موجود.', 404);
        }

        if (! $acc->entity_id || ! $acc->entity) {
            return $this->fail('no_entity', 'لا يمكن طلب نظام بدون كيان مرتبط.', 422);
        }

        $allowedModules = collect(SystemModule::cases())
            ->map(fn ($m) => $m->value)
            ->values()
            ->all();

        $validator = Validator::make($request->all(), [
            'module' => ['required', Rule::in($allowedModules)],
        ], [
            'module.required' => 'اختر النظام المطلوب.',
            'module.in'       => 'النظام المطلوب غير معروف.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $v = $validator->validated();

        $moduleRequest = null;

        DB::transaction(function () use ($acc, $v, &$moduleRequest) {
            $moduleRequest = ModuleRequest::create([
                'entity_id' => $acc->entity_id,
                'module'    => $v['module'],
                'status'    => 'pending',
            ]);
        });

        return $this->ok('تم إرسال طلب النظام (قيد المراجعة).', [
            'request_id' => $moduleRequest->id,
            'entity'     => [
                'id'   => $acc->entity->id,
                'name' => $acc->entity->name,
            ],
            'module'     => $moduleRequest->module,
            'status'     => $moduleRequest->status,
        ]);
    }

    /* =====================================================================
     * 8) حذف الحساب (مع حذف الكيان إن أصبح بلا حسابات)
     * ===================================================================== */
    public function destroy(Request $request, int $id)
    {
        $acc = Account::query()
            ->withoutGlobalScopes()
            ->find($id);

        if (! $acc) {
            return $this->fail('not_found', 'الحساب غير موجود.', 404);
        }

        $this->deleteAccountAndEntity($acc);

        return $this->ok('تم حذف الحساب (والكيان إن لم يعد يحتوي على حسابات أخرى).');
    }
}
