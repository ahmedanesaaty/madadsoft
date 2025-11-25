<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Services\WhatsProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Provider;
use App\Models\Accounts\Entity;

class WaRelayController extends Controller
{
    /* ================== Helpers: قراءة دومين المزود حسب الـ entity ================== */

    /**
     * نحاول نستنتج رقم الكيان من:
     *  - entity_id في الـ body أو الـ query (e_2 أو 2)
     *  - أو من session_name مثل e_2__wa_1
     * ثم نجيب المزود المرتبط به من جدول providers (is_active = true)،
     * ونرجع الدومين مضبوط بـ http/https.
     */





    private function resolveProviderBaseFromRequest(Request $req, ?string $sessionParam = null): ?string
    {
        try {
            $entityId = null;

            // 1) من entity_id في الـ body أو الـ query
            $slug = $req->input('entity_id') ?? $req->query('entity_id');
            if (is_string($slug) && $slug !== '') {
                $slug = trim($slug);

                // e_2 -> 2
                if (preg_match('/^e_(\d+)$/i', $slug, $m)) {
                    $entityId = (int) $m[1];
                } elseif (is_numeric($slug)) {
                    $entityId = (int) $slug;
                }
            }

            // 2) من session_name في الـ body أو من بارامتر الراوت
            if (!$entityId) {
                $session = (string) ($req->input('session_name') ?? $sessionParam ?? '');
                if ($session !== '' && preg_match('/^e_(\d+)__wa_\d+$/i', $session, $m)) {
                    $entityId = (int) $m[1];
                }
            }

            if (!$entityId || $entityId <= 0) {
                return null;
            }

            $entity = Entity::find($entityId);
            if (!$entity || empty($entity->provider_id)) {
                return null;
            }

            $provider = Provider::where('id', $entity->provider_id)
                ->where('is_active', true)
                ->first();

            if (!$provider) {
                return null;
            }

            $domain = trim((string) $provider->domain);
            if ($domain === '') {
                return null;
            }

            $domain = rtrim($domain, '/');
            if (!preg_match('#^https?://#i', $domain)) {
                $domain = 'http://' . $domain;
            }

            return $domain;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * يبني WhatsProvider للـ API:
     *  - يحاول استخدام دومين المزود المستنتج من request (entity_id / session_name)
     *  - لو ما وجد شيء يرجع WhatsProvider عادي يعتمد على config/env.
     */
    private function buildProviderForApi(Request $req, ?string $sessionParam = null): WhatsProvider
    {
        $base = $this->resolveProviderBaseFromRequest($req, $sessionParam);

        if ($base !== null && $base !== '') {
            return new WhatsProvider($base);
        }

        // fallback: نفس السلوك القديم
        return new WhatsProvider();
    }

    /* ================== باقي الـ Helpers كما هي ================== */

    private function activeTokenFromDb(): ?string
    {
        try {
            $row = Provider::where('is_active', true)->orderByDesc('id')->first();
            if (!$row) return null;
            foreach (['token', 'api_token', 'bearer_token', 'access_token'] as $col) {
                if (!empty($row->{$col}) && is_string($row->{$col})) {
                    return trim($row->{$col});
                }
            }
            return null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function buildProviderHeaders(Request $req, WhatsProvider $prov): array
    {
        $headers = [];

        if ($req->hasHeader('X-Provider-Authorization')) {
            $headers['Authorization'] = $req->header('X-Provider-Authorization');
        } elseif ($req->hasHeader('Authorization')) {
            $headers['Authorization'] = $req->header('Authorization');
        } else {
            $dbToken = $this->activeTokenFromDb();
            if ($dbToken !== null && $dbToken !== '') {
                $headers['Authorization'] = 'Bearer ' . $dbToken;
            }
        }

        if ($prov->authMode === 'header' && $prov->secret !== '') {
            $headers['X-Shared-Secret'] = $prov->secret;
            $headers['x-shared-secret'] = $prov->secret;
        }

        $headers['Accept'] = $req->header('Accept', 'application/json');

        if ($req->hasHeader('Idempotency-Key')) {
            $headers['Idempotency-Key'] = $req->header('Idempotency-Key');
        }

        foreach ($req->headers->all() as $name => $values) {
            $uc = strtoupper($name);
            if (str_starts_with($uc, 'X-PROV-')) {
                $headers[substr($name, 6)] = $req->header($name);
            }
        }

        return $headers;
    }

    private function providerRoot(WhatsProvider $prov): string
    {
        $prefix = trim((string) (config('whats.provider.prefix') ?? env('WHATS_PATH_PREFIX', 'api')), '/');
        $root = rtrim($prov->base, '/');
        return $prefix !== '' ? $root . '/' . $prefix : $root;
    }

    private function proxy(Request $req, string $method, string $targetUrl, WhatsProvider $prov)
    {
        if ($prov->base === '') {
            return response()->json(
                ['error' => 'لم يتم ضبط عنوان المزود (WHATS_BASE_URL)'],
                503,
                ['Content-Type' => 'application/json; charset=utf-8']
            );
        }

        $headers = $this->buildProviderHeaders($req, $prov);

        $client  = Http::withOptions(['timeout' => $prov->timeout])->withHeaders($headers);
        $options = ['query' => $req->query()];
        $rawBody = $req->getContent();
        $ctype   = $req->header('Content-Type');

        if ($rawBody !== '' && $rawBody !== null) {
            $options['body'] = $rawBody;
            $options['headers']['Content-Type'] = $ctype ?: 'application/json';
        }

        $res  = $client->send($method, $targetUrl, $options);

        $resp = response($res->body(), $res->status());
        foreach ($res->headers() as $name => $vals) {
            foreach ((array) $vals as $v) {
                if ($name) $resp->header($name, $v);
            }
        }
        return $resp;
    }

    private function proxyFirstAvailable(Request $req, string $method, array $urls, WhatsProvider $prov)
    {
        $last = null;
        foreach ($urls as $u) {
            $r = $this->proxy($req, $method, $u, $prov);
            $code = $r->getStatusCode();
            if (!in_array($code, [404, 405, 501], true)) {
                return $r;
            }
            $last = $r;
        }
        return $last ?: response()->json(['error' => 'No provider endpoint matched'], 502);
    }

    /* ================== الجلسات ================== */

    public function store(Request $req)
    {
        // ✅ نبني WhatsProvider حسب entity_id / session_name إن وجدت
        $prov = $this->buildProviderForApi($req);
        $root = $this->providerRoot($prov);
        return $this->proxy($req, 'POST', $root . '/sessions', $prov);
    }

    public function status(Request $req, string $session)
    {
        $prov = $this->buildProviderForApi($req, $session);
        $root = $this->providerRoot($prov);
        return $this->proxy($req, 'GET', $root . '/sessions/' . rawurlencode($session) . '/status', $prov);
    }

    public function qr(Request $req, string $session)
    {
        $prov = $this->buildProviderForApi($req, $session);
        $root = $this->providerRoot($prov);
        return $this->proxy($req, 'GET', $root . '/sessions/' . rawurlencode($session) . '/qr', $prov);
    }

    public function groups(Request $req, string $session)
    {
        $prov = $this->buildProviderForApi($req, $session);
        $root = $this->providerRoot($prov);
        return $this->proxy($req, 'GET', $root . '/sessions/' . rawurlencode($session) . '/groups', $prov);
    }

    public function groupMembers(Request $req, string $session)
    {
        $prov = $this->buildProviderForApi($req, $session);
        $root = $this->providerRoot($prov);
        return $this->proxy($req, 'GET', $root . '/sessions/' . rawurlencode($session) . '/group-members', $prov);
    }

    public function destroy(Request $req, string $session)
    {
        $prov = $this->buildProviderForApi($req, $session);
        $root = $this->providerRoot($prov);
        return $this->proxy($req, 'DELETE', $root . '/sessions/' . rawurlencode($session), $prov);
    }

    /* ================== إرسال الردود ================== */

    public function reply(Request $req)
    {
        $prov    = $this->buildProviderForApi($req);
        $headers = $this->buildProviderHeaders($req, $prov);
        $client  = Http::withOptions(['timeout' => $prov->timeout])
                       ->withHeaders(array_merge($headers, ['Content-Type' => 'application/json']));

        $rootWithPrefix = $this->providerRoot($prov); // مثل http://host/api
        $rootNoPrefix   = rtrim($prov->base, '/');    // مثل http://host
        $roots          = array_unique([$rootWithPrefix, $rootNoPrefix]);

        $session = (string) $req->input('session_name');
        $encSess = rawurlencode($session);
        $chatId  = (string) $req->input('chat_id');
        $text    = (string) $req->input('text');
        $qidRaw  = (string) $req->input('quoted_id');

        // توليد بدائل محتملة لـ quoted_id (بدون تغيير جسم العميل، فقط نضيف مفاتيح مناسبة)
        $variants = [];
        $variants[] = $qidRaw;
        // احذف true_/false_ + JID واترك الـ HEX
        if (preg_match('/^(true|false)_([^_]+)_([A-Fa-f0-9]+)(?:_.+)?$/', $qidRaw, $m)) {
            $variants[] = $m[3];
        }
        // آخر جزء قبل @
        $parts = explode('_', $qidRaw);
        $last  = end($parts);
        $variants[] = preg_replace('/@.*/', '', $last);
        // احذف أي لاحقة @lid
        $variants[] = preg_replace('/@.*/', '', $qidRaw);

        // صيغ case مختلفة
        $more = [];
        foreach ($variants as $v) {
            $v = trim($v);
            if ($v === '') continue;
            $more[] = $v;
            $more[] = strtolower($v);
            $more[] = strtoupper($v);
        }
        $variants = array_values(array_unique(array_filter($more)));

        // قائمة المسارات الشائعة (بدون/مع session وبأسماء مختلفة)
        $urls = [];
        foreach ($roots as $root) {
            // بدون الجلسة
            $urls[] = $root . '/messages/reply';
            $urls[] = $root . '/message/reply';
            $urls[] = $root . '/messages/send';
            $urls[] = $root . '/message/send';
            $urls[] = $root . '/send-message';
            $urls[] = $root . '/sendMessage';
            $urls[] = $root . '/sendText';
            $urls[] = $root . '/reply';

            if ($session !== '') {
                // مباشرة مع الجلسة
                $urls[] = $root . "/{$encSess}/messages/reply";
                $urls[] = $root . "/{$encSess}/message/reply";
                $urls[] = $root . "/{$encSess}/messages/send";
                $urls[] = $root . "/{$encSess}/message/send";
                $urls[] = $root . "/{$encSess}/send-message";
                $urls[] = $root . "/{$encSess}/sendMessage";
                $urls[] = $root . "/{$encSess}/sendText";
                $urls[] = $root . "/{$encSess}/reply";

                // عبر sessions
                $urls[] = $root . "/sessions/{$encSess}/messages/reply";
                $urls[] = $root . "/sessions/{$encSess}/message/reply";
                $urls[] = $root . "/sessions/{$encSess}/messages/send";
                $urls[] = $root . "/sessions/{$encSess}/message/send";
                $urls[] = $root . "/sessions/{$encSess}/send-message";
                $urls[] = $root . "/sessions/{$encSess}/sendMessage";
                $urls[] = $root . "/sessions/{$encSess}/sendText";
                $urls[] = $root . "/sessions/{$encSess}/reply";

                // عبر instance (لبعض المزودين)
                $urls[] = $root . "/instance/{$encSess}/messages/reply";
                $urls[] = $root . "/instance/{$encSess}/message/reply";
                $urls[] = $root . "/instance/{$encSess}/messages/send";
                $urls[] = $root . "/instance/{$encSess}/message/send";
                $urls[] = $root . "/instance/{$encSess}/send-message";
                $urls[] = $root . "/instance/{$encSess}/sendMessage";
                $urls[] = $root . "/instance/{$encSess}/sendText";
                $urls[] = $root . "/instance/{$encSess}/reply";
            }
        }
        $urls = array_values(array_unique($urls));

        // سنبقي جسم العميل كما هو ونضيف مفاتيح متوافقة، ونبدّل قيمة الـ quoted لكل محاولة
        foreach ($urls as $endpoint) {
            foreach ($variants as $qid) {
                $payload = array_merge($req->all(), [
                    'session'           => $session,
                    'sessionId'         => $session,
                    'session_name'      => $session,

                    'to'                => $chatId,
                    'phone'             => $chatId,
                    'chatId'            => $chatId,
                    'jid'               => $chatId,
                    'number'            => preg_replace('/@.*/', '', $chatId),

                    'text'              => $text,
                    'message'           => $text,
                    'body'              => $text,

                    'messageId'         => $qid,
                    'quotedMsgId'       => $qid,
                    'quotedMessageId'   => $qid,
                    'replyMessageId'    => $qid,
                    'reply_to'          => $qid,

                    'isGroup'           => (str_contains($chatId, '@g.us') || str_contains($chatId, '-')),
                ]);

                try {
                    $res  = $client->post($endpoint, $payload);
                    $code = $res->status();
                    if (!in_array($code, [404, 405, 501], true)) {
                        return response($res->body(), $code)->withHeaders($res->headers());
                    }
                } catch (\Throwable $e) {
                    // جرب المتبقي
                }
            }
        }

        return response()->json([
            'error'   => 'send_failed',
            'reason'  => 'No provider endpoint accepted quoted_id in any known format',
        ], 502);
    }

public function replyByChat(Request $req)
{
    try {

        $session  = $req->input('session_name');
        $chatId   = $req->input('chat_id');
        $text     = $req->input('text');
        $caption  = $req->input('media.caption');
        $filename = $req->input('media.filename');

        $mediaData = null;

        // إذا استلمنا ملف من form-data
        if ($req->hasFile('media')) {

            $file = $req->file('media');
            $finalName = $filename ?: $file->getClientOriginalName();

            // حفظ الملف في storage/public/uploads/tmp
            $path = $file->storeAs('uploads/tmp', $finalName, 'public');

            // إنتاج رابط HTTP
            $url = url('storage/' . $path);

            // صيغة البوت
            $mediaData = [
                "url"      => $url,
                "caption"  => $caption,
                "filename" => $finalName,
            ];
        }

        // بناء الحمولة
        $payload = [
            "session_name" => $session,
            "chat_id"      => $chatId,
            "text"         => $text,
        ];

        if ($mediaData) {
            $payload["media"] = $mediaData;
        }

        // جلب التوكن من الهيدر
        $token = $req->header('Authorization')
            ?: $req->header('X-Provider-Authorization')
            ?: ('Bearer ' . ($this->activeTokenFromDb() ?? ''));

        // إرسال للبوت
        $prov = $this->buildProviderForApi($req);
        $root = $this->providerRoot($prov);
        $botUrl = $root . "/reply-by-chat";

        $resp = Http::withHeaders([
            "Authorization" => $token,
            "Accept"        => "application/json",
            "Content-Type"  => "application/json",
        ])->post($botUrl, $payload);

        return response($resp->body(), $resp->status());

    } catch (\Throwable $e) {
        return response()->json([
            "error"   => "server_error",
            "message" => $e->getMessage(),
        ], 500);
    }
}



}
