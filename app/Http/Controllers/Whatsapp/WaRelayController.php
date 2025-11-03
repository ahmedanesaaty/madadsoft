<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Services\WhatsProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Provider;

class WaRelayController extends Controller
{
    /**
     * يجلب التوكن المفعّل من جدول المزوّد (أفضلية لأعمدة معروفة).
     */
    private function activeTokenFromDb(): ?string
    {
        try {
            $row = Provider::where('is_active', true)->orderByDesc('id')->first();
            if (!$row) return null;

            // جرّب عدة أسماء أعمدة محتملة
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

    /**
     * يبني هيدرز الطلب للمزوّد.
     * - إن وُجد X-Provider-Authorization أو Authorization في الطلب نمرّره كما هو.
     * - وإلا نستخدم التوكن المفعّل من قاعدة البيانات (Bearer).
     * - إن كان نمط المصادقة header وكان فيه secret نضيفه كرأس X-Shared-Secret.
     * - نمُرّر أي رؤوس تبدأ بـ X-Prov- كما هي إلى المزوّد بدون البادئة.
     */
    private function buildProviderHeaders(Request $req, WhatsProvider $prov): array
    {
        $headers = [];

        // أولوية: رأس مخصّص أو Authorization القادم من العميل
        if ($req->hasHeader('X-Provider-Authorization')) {
            $headers['Authorization'] = $req->header('X-Provider-Authorization');
        } elseif ($req->hasHeader('Authorization')) {
            $headers['Authorization'] = $req->header('Authorization');
        } else {
            // لا يوجد Authorization في الطلب → استخدم التوكن المفعّل من القاعدة
            $dbToken = $this->activeTokenFromDb();
            if ($dbToken !== null && $dbToken !== '') {
                $headers['Authorization'] = 'Bearer ' . $dbToken;
            }
        }

        // نمط مصادقة عبر هيدر مشترك
        if ($prov->authMode === 'header' && $prov->secret !== '') {
            $headers['X-Shared-Secret'] = $prov->secret;
            $headers['x-shared-secret'] = $prov->secret;
        }

        if ($accept = $req->header('Accept')) {
            $headers['Accept'] = $accept;
        }
        if ($req->hasHeader('Idempotency-Key')) {
            $headers['Idempotency-Key'] = $req->header('Idempotency-Key');
        }

        // مرّر أي رؤوس مخصّصة تبدأ بـ X-Prov-
        foreach ($req->headers->all() as $name => $values) {
            $uc = strtoupper($name);
            if (str_starts_with($uc, 'X-PROV-')) {
                $forwardName = substr($name, 6); // يحذف "X-Prov-"
                $headers[$forwardName] = $req->header($name);
            }
        }

        return $headers;
    }

    /** يبني جذر المزوّد + بادئة المسارات (مثلاً /api) */
    private function providerRoot(WhatsProvider $prov): string
    {
        $prefix = trim((string) (config('whats.provider.prefix') ?? env('WHATS_PATH_PREFIX', 'api')), '/');
        $root = rtrim($prov->base, '/');
        return $prefix !== '' ? $root . '/' . $prefix : $root;
    }

    /** بروكسي عام: يرسل كما هو ويعيد كما هو (status/body/headers) */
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
            $options['body'] = $rawBody; // نرسل البودي الخام كما وصل
            $options['headers']['Content-Type'] = $ctype ?: 'application/json';
        }

        $res  = $client->send($method, $targetUrl, $options);

        // استجابة مطابقة تمامًا
        $resp = response($res->body(), $res->status());
        foreach ($res->headers() as $name => $vals) {
            foreach ((array) $vals as $v) {
                if ($name) $resp->header($name, $v);
            }
        }
        return $resp;
    }

    /* ================== المسارات المطلوبة ================== */

    // POST /api/sessions  ← إنشاء جلسة
    public function store(Request $req)
    {
        $prov = new WhatsProvider();
        $root = $this->providerRoot($prov);
        $url  = $root . '/sessions';
        return $this->proxy($req, 'POST', $url, $prov);
    }

    // GET /api/sessions/{session}/status
    public function status(Request $req, string $session)
    {
        $prov = new WhatsProvider();
        $root = $this->providerRoot($prov);
        $url  = $root . '/sessions/' . rawurlencode($session) . '/status';
        return $this->proxy($req, 'GET', $url, $prov);
    }

    // GET /api/sessions/{session}/qr  (Accept: image/png أو application/json)
    public function qr(Request $req, string $session)
    {
        $prov = new WhatsProvider();
        $root = $this->providerRoot($prov);
        $url  = $root . '/sessions/' . rawurlencode($session) . '/qr';
        return $this->proxy($req, 'GET', $url, $prov);
    }

    // GET /api/sessions/{session}/groups
    public function groups(Request $req, string $session)
    {
        $prov = new WhatsProvider();
        $root = $this->providerRoot($prov);
        $url  = $root . '/sessions/' . rawurlencode($session) . '/groups';
        return $this->proxy($req, 'GET', $url, $prov);
    }

    // GET /api/sessions/{session}/group-members?chatId=...
    public function groupMembers(Request $req, string $session)
    {
        $prov = new WhatsProvider();
        $root = $this->providerRoot($prov);
        $url  = $root . '/sessions/' . rawurlencode($session) . '/group-members';
        return $this->proxy($req, 'GET', $url, $prov);
    }

    // DELETE /api/sessions/{session}
    public function destroy(Request $req, string $session)
    {
        $prov = new WhatsProvider();
        $root = $this->providerRoot($prov);
        $url  = $root . '/sessions/' . rawurlencode($session);
        return $this->proxy($req, 'DELETE', $url, $prov);
    }
}
