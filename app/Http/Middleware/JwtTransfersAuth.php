<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JwtTransfersAuth
{
    public function handle($request, Closure $next)
    {
        $request->attributes->set('auth_source', null);

        // اقرأ من config مع دعم TRANSFERS_JWT_SECRET ثم JWT_SECRET
        $primary      = trim((string) config('services.transfers.jwt.secret'));
        $algo         = (string) config('services.transfers.jwt.algo', 'HS256');
        $extraSecrets = (array) config('services.transfers.jwt.secrets', []);
        $allowedAlgos = (array) config('services.transfers.jwt.allowed_algos', ['HS256','HS512']);
        $publicMain   = (string) config('services.transfers.jwt.public', '');
        $publicList   = (array) config('services.transfers.jwt.publics', []);
        if (!$primary) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code'    => 'missing_secret',
                    'message' => 'TRANSFERS_JWT_SECRET / JWT_SECRET غير معرّف في .env',
                ],
            ], 500);
        }

        // لو فيه مستخدم Sanctum مصادق عليه، مرِّره
        if ($request->user()) {
            $request->attributes->set('auth_source', 'sanctum');
            return $next($request);
        }

        if (! $request->hasHeader('Authorization')) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code'    => 'no_authorization_header',
                    'message' => 'مفقود الهيدر Authorization.',
                    'hint'    => 'أرسل Authorization: Bearer <JWT>',
                ],
                'debug' => [
                    'route' => $request->method().' '.$request->path(),
                ],
            ], 401);
        }

        $auth = $request->header('Authorization', '');
        if (!preg_match('/^Bearer\s+(.+)/i', $auth, $m)) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code'    => 'invalid_authorization_format',
                    'message' => 'صيغة Authorization غير صحيحة. يجب أن تكون Bearer <token>.',
                ],
                'debug' => [
                    'prefix_preview' => substr($auth, 0, 16),
                ],
            ], 401);
        }

        $token = trim($m[1], " \t\r\n\0\x0B\"'");

        try {
            if (method_exists(JWT::class, 'setLeeway')) {
                JWT::setLeeway(30);
            }

            // جرّب بالمفتاح الأساسي، ثم مفاتيح احتياطية
            $secretsToTry = [$primary];
            $fallback = trim((string) env('JWT_SECRET', ''));
            if ($fallback !== '' && $fallback !== $primary) {
                $secretsToTry[] = $fallback;
            }
            foreach ($extraSecrets as $s) {
                $s = trim((string) $s);
                if ($s !== '' && !in_array($s, $secretsToTry, true)) $secretsToTry[] = $s;
            }
            // دعم مفاتيح واتساب كخيار احتياطي (في حال تم تمرير توكن الواتس هنا)
            $waSecret1 = trim((string) config('whats.provider.jwt_secret', ''));
            $waSecret2 = trim((string) env('WA_JS_SHARED_SECRET', ''));
            $waSecret3 = trim((string) env('WHATS_JWT_SECRET', ''));
            foreach ([$waSecret1, $waSecret2, $waSecret3] as $s) {
                if ($s !== '' && !in_array($s, $secretsToTry, true)) $secretsToTry[] = $s;
            }

            $claims = null;
            $lastError = null;
            // 1) محاولات HS* بمفاتيح سرية
            foreach ($secretsToTry as $sec) {
                foreach ($allowedAlgos as $tryAlgo) {
                    if (!str_starts_with((string) $tryAlgo, 'HS')) continue;
                    try {
                        $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($sec, (string) $tryAlgo));
                        $claims  = (array) $decoded;
                        $algo    = (string) $tryAlgo; // remember matched algo
                        break 2;
                    } catch (\Throwable $e) {
                        $lastError = $e;
                    }
                }
            }
            // 2) محاولات RS*/ES* بمفاتيح عامة (PEM)
            if ($claims === null) {
                $pubs = [];
                if (trim($publicMain) !== '') $pubs[] = trim($publicMain);
                foreach ($publicList as $p) { $p = trim((string) $p); if ($p !== '') $pubs[] = $p; }
                foreach ($pubs as $pub) {
                    foreach ($allowedAlgos as $tryAlgo) {
                        if (!preg_match('/^(RS|ES)/i', (string) $tryAlgo)) continue;
                        try {
                            $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($pub, (string) $tryAlgo));
                            $claims  = (array) $decoded;
                            $algo    = (string) $tryAlgo;
                            break 2;
                        } catch (\Throwable $e) {
                            $lastError = $e;
                        }
                    }
                }
            }
            if ($claims === null) {
                throw $lastError ?: new \RuntimeException('JWT verify failed');
            }

            $entityId = $claims['entity_id'] ?? null;
            if (!$entityId) {
                return response()->json([
                    'success' => false,
                    'error' => [
                        'code'    => 'missing_entity_id_in_jwt',
                        'message' => 'JWT لا يحتوي claim باسم entity_id.',
                    ],
                    'debug' => [
                        'claims' => $claims,
                    ],
                ], 401);
            }

            $request->attributes->set('auth_source', 'jwt');
            $request->attributes->set('entity_id_from_jwt', (int) $entityId);
            $request->attributes->set('jwt_claims', $claims);

            return $next($request);

        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code'    => 'jwt_decode_failed',
                    'message' => 'فشل تحليل الـ JWT.',
                    'detail'  => $e->getMessage(),
                ],
            ], 401);
        }
    }
}
