<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User; // 👈 موديل المستخدم
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminAuthApiController extends Controller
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

    /* ------------------------------------------------
     * 1) إنشاء حساب (تسجيل جديد)
     * ------------------------------------------------ */
    public function register(Request $request)
    {
        // ✅ التحقق من المدخلات
        $validator = Validator::make($request->all(), [
            'name'                  => ['required', 'string', 'max:191'],
            'email'                 => ['required', 'email', 'max:191', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'], // 👈 لازم ترسل password_confirmation
        ], [
            'name.required'         => 'ادخل الاسم.',
            'email.required'        => 'ادخل البريد الإلكتروني.',
            'email.email'           => 'البريد الإلكتروني غير صحيح.',
            'email.unique'          => 'هذا البريد الإلكتروني مسجّل مسبقاً.',
            'password.required'     => 'ادخل كلمة المرور.',
            'password.min'          => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed'    => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $data = $validator->validated();

        // ✅ توحيد الإيميل على شكل صغير بدون فراغات
        $email = mb_strtolower(trim($data['email']));

        // ✅ إنشاء المستخدم في جدول users
        $user = User::create([
            'name'             => trim($data['name']),
            'email'            => $email,
            'password'         => Hash::make($data['password']), // هاش مضبوط
            'email_verified_at'=> now(),                         // اعتبره مفعّل
            // لو حبيت تضيف entity_id / security_level / user_type أضفها هنا
            // 'entity_id'      => null,
            // 'security_level' => 1,
            // 'user_type'      => 'admin',
        ]);

        // ✅ إصدار توكن API للمستخدم الجديد
        $token = $user->createToken('admin_api')->plainTextToken;

        return $this->ok('تم إنشاء الحساب وتسجيل الدخول بنجاح.', [
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ], 201);
    }

    /* ------------------------------------------------
     * 2) تسجيل الدخول
     * ------------------------------------------------ */
    public function login(Request $request)
    {
        // ✅ التحقق من المدخلات
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ], [
            'email.required'    => 'ادخل البريد الإلكتروني.',
            'email.email'       => 'البريد الإلكتروني غير صحيح.',
            'password.required' => 'ادخل كلمة المرور.',
        ]);

        if ($validator->fails()) {
            return $this->fail('validation_error', 'حقول غير صالحة.', 422, [
                'validation_errors' => $validator->errors(),
            ]);
        }

        $data  = $validator->validated();
        $email = mb_strtolower(trim($data['email']));

        // ✅ 1) نجيب المستخدم من جدول users على حسب الإيميل
        // نستخدم LOWER للاحتياط (حالة الأحرف)
        $user = User::query()
            ->whereRaw('LOWER(email) = LOWER(?)', [$email])
            ->first();

        if (! $user) {
            // مافي مستخدم بهذا الإيميل
            return $this->fail('email_not_found', 'البريد الإلكتروني غير صحيح.', 401);
        }

        // ✅ 2) نتحقق من كلمة المرور يدويًا باستخدام Hash::check
        if (! Hash::check($data['password'], $user->password)) {
            return $this->fail('password_incorrect', 'كلمة المرور غير صحيحة.', 401);
        }

        // ✅ 3) (اختياري) منع دخول مستخدم محذوف / معطّل لو تستخدم destroyed_at أو غيره
        // if (! is_null($user->destroyed_at)) {
        //     return $this->fail('user_disabled', 'هذا المستخدم معطّل أو محذوف.', 403);
        // }

        // ✅ 4) نُسجل دخوله في السيشن (لو حبيت) + نُصدر توكن API
        Auth::login($user, $data['remember'] ?? false);

        $token = $user->createToken('admin_api')->plainTextToken;

        return $this->ok('تم تسجيل الدخول بنجاح.', [
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /* ------------------------------------------------
     * 3) بيانات المستخدم الحالي
     * ------------------------------------------------ */
    public function me(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return $this->fail('unauthenticated', 'غير مسجل الدخول.', 401);
        }

        return $this->ok('تم الجلب بنجاح.', [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
        ]);
    }

    /* ------------------------------------------------
     * 4) تسجيل الخروج
     * ------------------------------------------------ */
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $request->user()->currentAccessToken()) {
            // حذف التوكن الحالي فقط
            $request->user()->currentAccessToken()->delete();
        }

        return $this->ok('تم تسجيل الخروج بنجاح.');
    }
}
