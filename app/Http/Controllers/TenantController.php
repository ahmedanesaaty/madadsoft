<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    protected function issueOtp(Account $acc): string
    {
        $acc->otp_code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $acc->save();
        try { event(new \App\Events\SendOTP($acc)); } catch (\Throwable $e) {}
        return $acc->otp_code;
    }

    /* ===== API ===== */

    // POST /api/v1/auth/register
    public function register(Request $r)
    {
        $data = $r->validate([
            'name'                 => 'required',
            'phone'                => 'required',
            'password'             => 'required|confirmed',
        ]);

        // لا نلمس id — يُنشئه MySQL تلقائياً (AUTO_INCREMENT)
        $acc = new Account();
        $acc->name     = (string) $data['name'];
        $acc->username = (string) $data['phone']; // نفس ما أدخله المستخدم
        $acc->phone    = (string) $data['phone']; // بدون أي تعديل
        $acc->password = Hash::make($data['password']);
        $acc->save();

        $otp   = $this->issueOtp($acc);
        $token = $acc->createToken('api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الحساب وإصدار التوكن وتوليد رمز المصادقة.',
            'token'   => $token,
            'data'    => [
                'id'              => $acc->id,
                'username'        => $acc->username,
                'name'            => $acc->name,
                'phone'           => $acc->phone,
                'current_team_id' => $acc->current_team_id, // قد تكون null
                'otp_code'        => $otp,                  // لإرساله من طرفك
            ],
        ], 201);
    }

    // POST /api/v1/auth/verify-otp
    public function verifyOtp(Request $r)
    {
        // يدعم التحقق عبر التوكن أو عبر login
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
            return response()->json(['success'=>false,'message'=>'الحساب غير موجود.'], 404);
        }
        if (!$acc->otp_code || $acc->otp_code !== $code) {
            return response()->json(['success'=>false,'message'=>'رمز غير صحيح.'], 422);
        }

        $acc->otp_activated_at = now();
        $acc->otp_code = null;
        $acc->save();

        // توكن جديد اختياري
        $token = $acc->createToken('api')->plainTextToken;

        return [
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
        ];
    }

    // POST /api/v1/auth/login
    public function login(Request $r)
    {
        $data = $r->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $acc = $this->findByLogin((string) $data['username']);
        if (!$acc || !Hash::check((string) $data['password'], $acc->password)) {
            return response()->json(['success'=>false,'message'=>'بيانات خاطئة.'], 422);
        }

        $acc->last_login = now();
        $acc->is_login   = 1;
        $acc->agent      = substr((string) $r->userAgent(), 0, 1000);
        $acc->host       = $r->ip();
        $acc->save();

        $token = $acc->createToken('api')->plainTextToken;

        return [
            'success' => true,
            'token'   => $token,
            'data'    => [
                'id'              => $acc->id,
                'username'        => $acc->username,
                'name'            => $acc->name,
                'phone'           => $acc->phone,
                'current_team_id' => $acc->current_team_id,
            ],
        ];
    }

    // GET /api/v1/auth/me
    public function me(Request $r)
    {
        $u = $r->user('sanctum') ?? $r->user();
        return $u ? [
            'id'              => $u->id,
            'username'        => $u->username,
            'name'            => $u->name,
            'phone'           => $u->phone,
            'current_team_id' => $u->current_team_id,
        ] : response()->json(null, 401);
    }

    // POST /api/v1/auth/logout
    public function logout(Request $r)
    {
        $u = $r->user('sanctum') ?? $r->user();
        if ($u) {
            $token = $u->currentAccessToken();
            if ($token && method_exists($token, 'delete')) {
                $u->tokens()->where('id', $token->id ?? null)->delete();
            } else {
                $u->tokens()->delete();
            }
            $u->is_login = 0;
            $u->save();
        }
        return ['success' => true];
    }

    // POST /api/v1/tenants { name }
    public function createCompany(Request $r)
    {
        $r->validate(['name' => 'required']);
        $user = $r->user('sanctum') ?? $r->user();
        if (!$user) return response()->json(['success'=>false,'message'=>'غير مصرح.'], 401);

        $team = app(\App\Filament\Tenants\Actions\CreateTeam::class)->create($user, [
            'name' => (string) $r->input('name'),
        ]);

        // تحديث current_team_id بشكل واقعي
        $user->current_team_id = $team->id;
        $user->save();

        if (method_exists($user, 'switchTeam')) $user->switchTeam($team);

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
