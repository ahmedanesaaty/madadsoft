<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\CurrencyRate;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CurrencyRateCrudController extends Controller
{
    /* يحدّد الـ tenant للطلب الحالي */
    protected function entityIdForUser($user): int
    {
        return (int) ($user->current_team_id ?? $user->id);
    }

    /* إخراج موحّد وخفيف */
    protected function ok($data = null, string $msg = 'ok', int $code = 200)
    {
        return response()->json(['success' => true, 'message' => $msg, 'data' => $data], $code);
    }

    protected function fail($msg, int $code = 400, $error = null)
    {
        return response()->json(['success' => false, 'error' => ['message' => $msg, 'detail' => $error]], $code);
    }

    protected function pagePayload($paginator)
    {
        return [
            'current_page' => (int) $paginator->currentPage(),
            'per_page'     => (int) $paginator->perPage(),
            'total'        => (int) $paginator->total(),
            'data'         => collect($paginator->items())->values(),
        ];
    }

    protected function transformRow(CurrencyRate $m): array
    {
        return [
            'id'            => (int) $m->id,
            'entity_id'     => (int) $m->entity_id,
            'currency_id'   => (int) $m->currency_id,
            'currency_name' => optional($m->currency)->currencie_name,
            'rate'          => (string) $m->rate,
            'created_at'    => optional($m->created_at)->toDateTimeString(),
            'updated_at'    => optional($m->updated_at)->toDateTimeString(),
        ];
    }

    /* =========================
               CRUD
       ========================= */

    // GET  /api/billing/rates
    public function index(Request $r)
    {
        $eid     = $this->entityIdForUser($r->user());
        $perPage = (int) min(max((int) $r->integer('per_page', 25), 1), 100);

        $rows = CurrencyRate::query()
            ->with(['currency:id,currencie_name'])
            ->where('entity_id', $eid)
            ->select(['id','entity_id','currency_id','rate','created_at','updated_at'])
            ->orderByDesc('id')
            ->paginate($perPage);

        $payload = $this->pagePayload($rows);
        $payload['data'] = collect($rows->items())->map(fn($m) => $this->transformRow($m))->values();

        return $this->ok($payload);
    }

    // POST /api/billing/rates
    public function store(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'currency_id' => [
                'required','integer','min:1',
                Rule::exists((new Currency)->getTable(), 'id')
                    ->where(fn($q) => $q->where('entity_id',$eid)),
            ],
            'rate' => ['required','numeric','min:0'],
        ], [
            'currency_id.required' => 'اختر العملة.',
            'rate.required'        => 'أدخل سعر الصرف.',
        ]);

        try {
            $m = DB::transaction(function () use ($eid, $data) {
                return CurrencyRate::create([
                    'entity_id'   => $eid,
                    'currency_id' => (int) $data['currency_id'],
                    'rate'        => $data['rate'],
                ])->load(['currency:id,currencie_name']);
            });
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), '23000') || str_contains($e->getMessage(), 'unique')) {
                return $this->fail('يوجد سعر مُسجَّل لهذه العملة داخل نفس الجهة.', 422);
            }
            return $this->fail('فشل إنشاء السجل.', 500, $e->getMessage());
        }

        return $this->ok($this->transformRow($m), 'تم الإنشاء', 201);
    }

    // PUT/PATCH /api/billing/rates/{id}
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $m   = CurrencyRate::where('entity_id',$eid)->find($id);
        if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

        $data = $r->validate([
            'currency_id' => [
                'sometimes','required','integer','min:1',
                Rule::exists((new Currency)->getTable(), 'id')
                    ->where(fn($q) => $q->where('entity_id',$eid)),
            ],
            'rate' => ['sometimes','required','numeric','min:0'],
        ], [
            'currency_id.required' => 'اختر العملة.',
            'rate.required'        => 'أدخل سعر الصرف.',
        ]);

        $payload = [
            'currency_id' => array_key_exists('currency_id',$data) ? (int)$data['currency_id'] : $m->currency_id,
            'rate'        => array_key_exists('rate',$data)        ? $data['rate']            : $m->rate,
        ];

        try {
            DB::transaction(function () use ($m, $payload) {
                $m->fill($payload)->save();
            });
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), '23000') || str_contains($e->getMessage(), 'unique')) {
                return $this->fail('يوجد سعر مُسجَّل لهذه العملة داخل نفس الجهة.', 422);
            }
            return $this->fail('فشل تحديث السجل.', 500, $e->getMessage());
        }

        $m->load(['currency:id,currencie_name']);

        return $this->ok($this->transformRow($m), 'تم التحديث');
    }

    // DELETE /api/billing/rates/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $m   = CurrencyRate::where('entity_id',$eid)->find($id);
        if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

        $m->delete();

        return $this->ok(null, 'تم الحذف');
    }
}
