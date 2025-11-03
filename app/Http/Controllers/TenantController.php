<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Filament\Events\Auth\Registered;

class TenantController extends Controller
{
    /* ===== Helpers ===== */

    protected function findByLogin(string $login): ?Account
    {
        return Account::where('username', $login)
            ->orWhere('phone', $login)
            ->orWhere('email', $login)
            ->first();
    }

    protected function makeOtp(): string
    {
        // نفس أسلوب الويب بالضبط
        return substr(number_format(time() * rand(), 0, '', ''), 0, 6);
    }

    /* ===== API ===== */

    // POST /api/auth/register
    public function register(Request $r)
    {
        // بدون confirmed وبدون أي فلترة إضافية
        $data = $r->validate([
            'name'     => 'required',
            'phone'    => 'required',
            'password' => 'required',
        ]);

        // إن وُجد حساب بنفس الهاتف/اليوزر -> أصدر توكن و OTP وارجعهم
        $existing = $this->findByLogin((string) $data['phone']);
        if ($existing) {
            $existing->otp_code = $this->makeOtp();
            $existing->save();

            $token = $existing->createToken('api')->plainTextToken;

            return response()->json([
                'success'  => true,
                'message'  => 'الحساب موجود — تم إصدار توكن ورمز المصادقة.',
                'token'    => $token,
                'otp_code' => $existing->otp_code,
                'data'     => [
                    'id'       => $existing->id,
                    'username' => $existing->username,
                    'name'     => $existing->name,
                    'phone'    => $existing->phone,
                ],
            ], 200);
        }

        // غير موجود: أنشئ بنفس منطق الويب (username = phone) ثم أصدِر توكن و OTP
        $user = DB::transaction(function () use ($data) {
            $acc = new Account();
            $acc->name     = (string) $data['name'];
            $acc->username = (string) $data['phone'];
            $acc->phone    = (string) $data['phone'];
            // نخزّن كما تأتي (الموديل عندك إن كان فيه mutator/cast للـpassword سيطبّق)
            $acc->password = (string) $data['password'];
            $acc->save();

            // حدث الويب (نحميه حتى لا يسبب 500)
            try { event(new Registered($acc)); } catch (\Throwable $e) {}

            // OTP داخلي مثل الويب
            $acc->otp_code = $this->makeOtp();
            $acc->save();

            // مثل الويب (محمي من الأخطاء)
            try { session()->put('user_email', $acc->phone); } catch (\Throwable $e) {}

            return $acc;
        });

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'success'  => true,
            'message'  => 'تم إنشاء الحساب وإصدار التوكن والرمز.',
            'token'    => $token,
            'otp_code' => $user->otp_code,
            'data'     => [
                'id'       => $user->id,
                'username' => $user->username,
                'name'     => $user->name,
                'phone'    => $user->phone,
            ],
        ], 201);
    }

    // POST /api/auth/verify-otp (اختياري)
    public function verifyOtp(Request $r)
    {
        $user = $r->user('sanctum') ?? $r->user();

        if ($user instanceof Account) {
            $acc  = $user;
            $code = (string) $r->input('code', '');
        } else {
            $r->validate(['login' => 'required', 'code' => 'required']);
            $acc  = $this->findByLogin((string) $r->input('login'));
            $code = (string) $r->input('code');
        }

        if (!$acc) {
            return response()->json(['success' => false, 'message' => 'الحساب غير موجود.'], 404);
        }

        if (!$acc->otp_code || $acc->otp_code !== $code) {
            return response()->json(['success' => false, 'message' => 'رمز غير صحيح.'], 422);
        }

        $acc->otp_activated_at = now();
        $acc->otp_code = null;
        $acc->save();

        $token = $acc->createToken('api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'تم التحقق من الرمز.',
            'token'   => $token,
            'data'    => [
                'id'              => $acc->id,
                'username'        => $acc->username,
                'name'            => $acc->name,
                'phone'           => $acc->phone,
                'current_team_id' => $acc->current_team_id,
            ],
        ]);
    }

    // POST /api/auth/login
    public function login(Request $r)
    {
        $data = $r->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $acc = $this->findByLogin((string) $data['username']);

        // ندعم تخزين كلمة المرور كسلسلة عادية أو مُهشّرة
        $stored = (string) ($acc->password ?? '');
        $ok = false;
        if ($acc) {
            if (preg_match('/^\$2y\$/', $stored) || str_starts_with($stored, '$argon2')) {
                $ok = Hash::check((string) $data['password'], $stored);
            } else {
                $ok = hash_equals($stored, (string) $data['password']);
            }
        }

        if (!$acc || !$ok) {
            return response()->json(['success' => false, 'message' => 'بيانات خاطئة.'], 422);
        }

        $acc->last_login = now();
        $acc->is_login   = 1;
        $acc->agent      = substr((string) $r->userAgent(), 0, 1000);
        $acc->host       = $r->ip();
        $acc->save();

        $token = $acc->createToken('api')->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,
            'data'    => [
                'id'              => $acc->id,
                'username'        => $acc->username,
                'name'            => $acc->name,
                'phone'           => $acc->phone,
                'current_team_id' => $acc->current_team_id,
            ],
        ]);
    }

    // GET /api/auth/me
    public function me(Request $r)
    {
        $u = $r->user('sanctum') ?? $r->user();

        return $u ? response()->json([
            'id'              => $u->id,
            'username'        => $u->username,
            'name'            => $u->name,
            'phone'           => $u->phone,
            'current_team_id' => $u->current_team_id,
        ]) : response()->json(null, 401);
    }

    // POST /api/auth/logout
    public function logout(Request $r)
    {
        $u = $r->user('sanctum') ?? $r->user();

        if ($u) {
            $token = method_exists($u, 'currentAccessToken') ? $u->currentAccessToken() : null;

            if ($token && method_exists($token, 'delete')) {
                $u->tokens()->where('id', $token->id ?? null)->delete();
            } else {
                $u->tokens()->delete();
            }

            $u->is_login = 0;
            $u->save();
        }

        return response()->json(['success' => true]);
    }

    // POST /api/tenants  { name }
    public function createCompany(Request $r)
    {
        $r->validate(['name' => 'required']);

        $user = $r->user('sanctum') ?? $r->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'غير مصرح.'], 401);
        }

        $team = app(\App\Filament\Tenants\Actions\CreateTeam::class)->create($user, [
            'name' => (string) $r->input('name'),
        ]);

        $user->current_team_id = $team->id;
        $user->save();

        if (method_exists($user, 'switchTeam')) {
            $user->switchTeam($team);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'team_id'         => $team->id,
                'name'            => $team->name,
                'current_team_id' => $user->current_team_id,
            ],
        ], 201);
    }
}
