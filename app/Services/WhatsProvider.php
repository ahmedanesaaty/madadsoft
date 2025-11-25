<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Firebase\JWT\JWT;
use App\Models\Provider;

class WhatsProvider
{
    public string $base;
    public string $secret;
    public string $algo;
    public int $timeout;
    public string $authMode; 
    public bool $debugHeaders;


public function __construct(
    ?string $base = null,
    ?string $secret = null,
    int $timeout = 20
) {
    $cfg = (array) config('whats.provider', []);

    // ✅ لا تستدعي activeBaseFromDb إلا إذا لم يُمرَّر base
    $dbBase = null;
    if ($base === null) {
        $dbBase = $this->activeBaseFromDb();
    }

    $baseUrl = $base ?? $dbBase ?? ($cfg['base_url'] ?? (env('WHATS_BASE_URL') ?: env('WA_JS_START_URL') ?: ''));
    $baseUrl = rtrim((string) $baseUrl, '/');
    if ($baseUrl !== '' && !preg_match('#^https?://#i', $baseUrl)) {
        $baseUrl = 'http://' . $baseUrl;
    }
    $this->base = $baseUrl;

    // Secret / Auth
    $this->secret = trim((string) (
        $secret
        ?? ($cfg['jwt_secret'] ?? (env('WA_JS_SHARED_SECRET') ?: env('WHATS_JWT_SECRET') ?: env('JWT_SECRET') ?: ''))
    ));

    $this->algo         = (string) ($cfg['jwt_algo'] ?? env('JWT_ALGO', 'HS256'));
    $this->timeout      = $timeout ?: (int) ($cfg['timeout'] ?? env('WA_JS_TIMEOUT', 30));
    $this->authMode     = strtolower((string) ($cfg['auth_mode'] ?? env('WA_AUTH_MODE', 'bearer')));
    $this->debugHeaders = (bool) env('WA_DEBUG_HEADERS', false);

    // أخفّ في اللوج:
    $this->log('info', 'WA init', [
        'base_url'    => $this->base,
        'has_secret'  => $this->secret !== '',
        'algo'        => $this->algo,
        'timeout'     => $this->timeout,
        'auth_mode'   => $this->authMode,
        'app_url'     => (string) config('app.url'),
    ]);
}


    // ===== (جديد) قراءة الدومين الفعّال من جدول providers =====
      // ===== قراءة الدومين الفعّال من providers حسب الكيان الحالي =====
    private function activeBaseFromDb(): ?string
    {
        try {
            // 1) حاول الحصول على الكيان الحالي من الـ tenant (لو داخل لوحة Filament)
            $tenant = Filament::getTenant();
            if ($tenant instanceof Entity) {
                $entity = $tenant;
            } else {
                // 2) أو من المستخدم الحالي: current_team_id هو رقم الكيان
                $user = Filament::auth()->user();
                $entityId = (int) ($user?->current_team_id ?? 0);
                $entity   = $entityId > 0 ? Entity::find($entityId) : null;
            }

            if (!$entity) {
                $this->log('warning', 'WA provider: no entity for tenant/user');
                return null;
            }

            if (empty($entity->provider_id)) {
                $this->log('warning', 'WA provider: entity has no provider_id', [
                    'entity_id' => $entity->id,
                ]);
                return null;
            }

            // 3) ابحث عن المزوّد المرتبط بهذا الكيان ويكون مفعل
            $provider = Provider::where('id', $entity->provider_id)
                ->where('is_active', true)
                ->first();

            if (!$provider) {
                $this->log('warning', 'WA provider: provider not active or missing', [
                    'entity_id'   => $entity->id,
                    'provider_id' => $entity->provider_id,
                ]);
                return null;
            }

            // 4) تحضير الدومين
            $domain = trim((string) $provider->domain);
            if ($domain === '') {
                $this->log('warning', 'WA provider: provider domain empty', [
                    'provider_id' => $provider->id,
                ]);
                return null;
            }

            $domain = rtrim($domain, '/');
            if (!preg_match('#^https?://#i', $domain)) {
                $domain = 'http://' . $domain;
            }

            return $domain;
        } catch (\Throwable $e) {
            $this->log('error', 'WA provider: activeBaseFromDb failed', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    private function log(string $level, string $message, array $context = []): void
    {
        try { Log::{$level}($message, $context); } catch (\Throwable) {}
    }

    public function sessionName(int $entityNum, int $waNum): string
    {
        return 'e_' . $entityNum . '__wa_' . $waNum;
    }

    public function token(int $accountId, int $entityNum, string $sessionName): string
    {
        if ($this->authMode === 'bearer' && $this->secret === '') {
            throw new \RuntimeException('JWT secret not configured for bearer auth');
        }

        $payload = [
            'iss'       => (string) config('app.url'),
            'sub'       => $accountId,
            'entity_id' => $entityNum,
            'session'   => $sessionName,
            'iat'       => time(),
            'nonce'     => bin2hex(random_bytes(8)),
        ];

        return JWT::encode($payload, $this->secret !== '' ? $this->secret : 'secret', $this->algo ?: 'HS256');
    }

    protected function http(?string $bearerToken = null)
    {
        $h = Http::withOptions(['timeout' => $this->timeout])->acceptJson();

        if ($this->authMode === 'bearer' && $bearerToken) {
            $h = $h->withToken($bearerToken, 'Bearer');
        } elseif ($this->authMode === 'header' && $this->secret !== '') {
            $h = $h->withHeaders([
                'X-Shared-Secret' => $this->secret,
                'x-shared-secret' => $this->secret,
            ]);
        }

        if ($this->debugHeaders) {
            $this->log('error', 'WA http headers mode', [
                'auth_mode' => $this->authMode,
                'has_bearer'=> (bool)$bearerToken,
                'has_secret'=> $this->secret !== '',
            ]);
        }

        return $h;
    }

    protected function sess(string $sessionName): string
    {
        return $this->base . '/api/sessions/' . rawurlencode($sessionName);
    }

    /* ===================== API ===================== */

    /** إنشاء جلسة — نرسل snake_case + camelCase معًا. */
    public function createSession(string $entitySlug, string $waSlug, string $sessionName, ?string $bearerToken): array
    {
        if ($this->base === '') {
            $this->log('error', 'WA create: base empty');
            return ['error' => 'Base URL not configured'];
        }

        try {
            $url  = $this->base . '/api/sessions';

            $data = [
                // snake_case
                'entity_id'           => $entitySlug,   // e_1
                'whatsapp_account_id' => $waSlug,       // wa_1
                'session_name'        => $sessionName,  // e_1__wa_1
                // camelCase
                'entityId'            => $entitySlug,
                'whatsAppAccountId'   => $waSlug,
                'sessionName'         => $sessionName,
            ];

            $this->log('error', 'WA create request', [
                'url'       => $url,
                'json'      => $data,
                'auth_mode' => $this->authMode,
            ]);

            $res     = $this->http($bearerToken)->asJson()->post($url, $data);
            $code    = $res->status();
            $bodyRaw = $res->body();
            $json    = $res->json();

            $this->log('error', 'WA create response', ['status_code' => $code, 'body' => $bodyRaw]);

            return is_array($json) ? $json : ['status_code' => $code, 'body' => $bodyRaw];
        } catch (\Throwable $e) {
            $this->log('error', 'WA create exception', ['error' => $e->getMessage()]);
            return ['error' => $e->getMessage()];
        }
    }

    /** حالة الجلسة — يعيد الرد الخام كنص. */
    public function status(string $sessionName, ?string $bearerToken): string
    {
        if ($this->base === '') {
            $this->log('error', 'WA status: base empty');
            return '';
        }

        try {
            $url = $this->sess($sessionName) . '/status';
            $this->log('error', 'WA status request', [
                'url'       => $url,
                'auth_mode' => $this->authMode,
            ]);

            $res  = $this->http($bearerToken)->get($url);
            $code = $res->status();
            $body = $res->body();

            if ($res->header('content-type') && str_contains(strtolower($res->header('content-type')), 'application/json')) {
                $json = $res->json();
                $this->log('error', 'WA status response (json)', ['status_code' => $code, 'json' => $json]);
                return is_array($json) && isset($json['status']) ? (string)$json['status'] : json_encode($json, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
            }

            $this->log('error', 'WA status response (raw)', ['status_code' => $code, 'body' => $body]);
            return $body;
        } catch (\Throwable $e) {
            $this->log('error', 'WA status exception', ['error' => $e->getMessage()]);
            return 'ERROR ' . $e->getMessage();
        }
    }

    /** للتبديل عرض الأزرار فقط. */
    public function normalizedStatus(string $sessionName, ?string $bearerToken): string
    {
        try {
            $raw = strtoupper(str_replace(['-', ' ', '_'], '', (string) ($this->status($sessionName, $bearerToken) ?? '')));
            if ($raw === '') return '';
            if (str_contains($raw, 'QR') || str_contains($raw, 'SCAN')) return 'QR_READY';
            if ($raw === 'SUCCESSCHAT') return 'LINKED';
            if ($raw === 'READY' || $raw === 'LINKED' || $raw === 'SYNCED'
                || str_contains($raw, 'SUCCESS') || str_contains($raw, 'CONNECTED')) {
                return 'LINKED';
            }
            if (str_contains($raw, 'ERROR') || str_contains($raw, 'FAILED') || str_contains($raw, 'FAIL')) return 'ERROR';
            if (str_contains($raw, 'DELETED') || str_contains($raw, 'REMOVED') || str_contains($raw, 'NOTFOUND')) return 'DELETED';
            return 'LAUNCHING';
        } catch (\Throwable $e) {
            $this->log('error', 'WA normalize exception', ['error' => $e->getMessage()]);
            return 'LAUNCHING';
        }
    }

    /** QR — يرجّع base64 أو فارغ. */
    public function qr(string $sessionName, ?string $bearerToken): array
    {
        if ($this->base === '') return ['status' => '', 'png' => null];

        $r  = $this->http($bearerToken)->accept('*/*')->get($this->sess($sessionName) . '/qr');
        $ct = strtolower((string) $r->header('content-type'));

        $png = null; $status = null;

        if (str_starts_with($ct, 'image/')) {
            $png = base64_encode((string) $r->body());
        } else {
            $j = $r->json();
            if (is_array($j)) {
                $status = (string)($j['status'] ?? '');
                $img    = $j['png'] ?? ($j['image'] ?? ($j['base64'] ?? ($j['data'] ?? null)));
                if (is_string($img) && $img !== '') {
                    $png = str_contains($img, 'base64,') ? explode('base64,', $img, 2)[1] : $img;
                }
            }
        }

        return ['status' => $status, 'png' => $png];
    }

    /** المجموعات */
    public function groups(string $sessionName, ?string $bearerToken): array
    {
        if ($this->base === '') return [];

        $r    = $this->http($bearerToken)->get($this->sess($sessionName) . '/groups');
        $arr  = $r->json();
        $rows = is_array($arr) ? ($arr['groups'] ?? $arr) : [];

        $out = [];
        foreach ($rows as $g) {
            if (!is_array($g)) continue;
            $jid = (string) ($g['id'] ?? $g['jid'] ?? '');
            if ($jid === '') continue;
            $label = trim((string) ($g['name'] ?? $g['subject'] ?? ''));
            if ($label === '') $label = (string) preg_replace('/@.+$/', '', $jid) ?: $jid;
            $out[] = ['jid' => $jid, 'label' => $label];
        }
        return $out;
    }

    /** أعضاء مجموعة */
    public function groupMembers(string $sessionName, ?string $bearerToken, string $groupJid): array
    {
        if ($this->base === '') return [];

        $r    = $this->http($bearerToken)->get($this->sess($sessionName) . '/group-members', ['chatId' => $groupJid]);
        $arr  = $r->json();
        $rows = is_array($arr) ? ($arr['members'] ?? $arr) : [];

        $out = [];
        foreach ($rows as $m) {
            if (!is_array($m)) continue;
            $jid = (string) ($m['id'] ?? $m['jid'] ?? '');
            if ($jid === '') continue;

            $out[] = [
                'jid'      => $jid,
                'id_clean' => (string) (preg_replace('/@.+$/', '', $jid) ?: $jid),
                'name'     => trim((string) ($m['name'] ?? '')) ?: '—',
            ];
        }
        return $out;
    }

    /** حذف الجلسة — DELETE */
    public function deleteSession(string $sessionName, ?string $bearerToken): array|string
    {
        if ($this->base === '') return ['ok' => false, 'error' => 'Base URL not configured'];

        try {
            $url = $this->sess($sessionName);
            $this->log('error', 'WA delete request', ['url' => $url, 'session' => $sessionName, 'auth_mode' => $this->authMode]);

            $res   = $this->http($bearerToken)->delete($url);
            $code  = $res->status();
            $body  = $res->body();
            $json  = $res->json();
            $ok    = $res->successful();

            $this->log('error', 'WA delete response', ['status_code' => $code, 'body' => $body]);

            if (is_array($json)) {
                $json['status_code'] = $code;
                $json['ok']          = $ok;
                return $json;
            }
            return [
                'ok'          => $ok,
                'status_code' => $code,
                'body'        => $body,
            ];
        } catch (\Throwable $e) {
            $this->log('error', 'WA delete exception', ['error' => $e->getMessage()]);
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /* ======= إضافات مساعدة ======= */

    /** يطلب إنشاء الجلسة ثم يعيد الحالة raw + norm + flags مباشرة. */
    public function createThenStatus(string $entitySlug, string $waSlug, string $sessionName, ?string $bearerToken): array
    {
        $createRes = $this->createSession($entitySlug, $waSlug, $sessionName, $bearerToken);
        $raw  = (string) ($this->status($sessionName, $bearerToken) ?? '');
        $norm = $this->normalizedStatus($sessionName, $bearerToken);

        $u = strtoupper(str_replace(['-', ' ', '_'], '', $raw));
        $isSuccess = ($norm === 'LINKED') || $u === 'SUCCESSCHAT';
        $isError   = ($norm === 'ERROR') || str_contains($u, 'ERROR') || str_contains($u, 'FAILED') || str_contains($u, 'FAIL');
        $isDeleted = ($norm === 'DELETED');

        return [
            'create'      => $createRes,
            'status_raw'  => $raw,
            'status_norm' => $norm,
            'is_success'  => $isSuccess,
            'is_error'    => $isError,
            'is_deleted'  => $isDeleted,
        ];
    }

    /** true إذا كانت الجلسة متصلة الآن. */
    public function isConnected(string $sessionName, ?string $bearerToken): bool
    {
        $norm = $this->normalizedStatus($sessionName, $bearerToken);
        if ($norm === 'LINKED') return true;
        $raw = strtoupper(str_replace(['-', ' ', '_'], '', (string) ($this->status($sessionName, $bearerToken) ?? '')));
        return $raw === 'SUCCESSCHAT';
    }
}
