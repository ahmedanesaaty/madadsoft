<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CurrencyApiController extends Controller
{
    /* ===== Helpers ===== */

    protected function entityIdForUser($user): int
    {
        return (int) ($user->current_team_id ?? $user->id);
    }

    protected function ok($data = null, string $msg = 'ok', int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $msg,
            'data'    => $data,
        ], $code);
    }

    protected function fail($msg, int $code = 400, $error = null)
    {
        return response()->json([
            'success' => false,
            'error'   => ['message' => $msg, 'detail' => $error],
        ], $code);
    }

    protected function pagePayload($rows, int $fallbackPage = 1): array
    {
        return [
            'current_page' => $fallbackPage,
            'data'         => collect($rows)->values(),
        ];
    }

    protected function serialize(Currency $c): array
    {
        return [
            'id'             => $c->id,
            'entity_id'      => $c->entity_id,
            'currencie_name' => $c->currencie_name,
            'created_at'     => optional($c->created_at)->toDateTimeString(),
            'updated_at'     => optional($c->updated_at)->toDateTimeString(),
        ];
    }

    protected function validated(Request $r, ?int $ignoreId = null): array
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'currencie_name' => [
                'required', 'string', 'max:100',
                Rule::unique('currencies', 'currencie_name')
                    ->where(fn ($q) => $q->where('entity_id', $eid))
                    ->ignore($ignoreId),
            ],
        ], [
            'currencie_name.required' => 'اسم العملة مطلوب.',
            'currencie_name.unique'   => 'اسم العملة موجود مسبقاً في نفس الجهة.',
        ]);

        $data['currencie_name'] = trim((string) $data['currencie_name']);

        return $data;
    }

    /* ===== Endpoints (بدون فرز/فلترة/تقسيم) ===== */

    // GET /api/auth/currencies
    public function index(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());
        $rows = Currency::where('entity_id', $eid)->get();

        $mapped = collect($rows)->map(fn ($c) => $this->serialize($c))->values();

        return $this->ok(['current_page' => 1, 'data' => $mapped]);
    }

    // GET /api/auth/currencies/{id}
    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = Currency::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('السجل غير موجود.', 404);

        return $this->ok($this->pagePayload([ $this->serialize($row) ]));
    }

    // POST /api/auth/currencies   { currencie_name }
    public function store(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());
        $data = $this->validated($r);

        try {
            // فحص يدوي Case-insensitive للاحتياط
            $exists = Currency::where('entity_id', $eid)
                ->whereRaw('LOWER(currencie_name) = ?', [mb_strtolower($data['currencie_name'])])
                ->exists();

            if ($exists) {
                return $this->fail('اسم العملة موجود مسبقاً في نفس الجهة.', 422);
            }

            $row = Currency::create([
                'entity_id'      => $eid,
                'currencie_name' => $data['currencie_name'],
            ]);

            return $this->ok($this->pagePayload([ $this->serialize($row) ]), 'تم إنشاء العملة', 201);
        } catch (\Throwable $e) {
            Log::error('Currency store failed: '.$e->getMessage(), ['trace'=>$e->getTraceAsString()]);
            return $this->fail('تعذر إنشاء العملة.', 500, $e->getMessage());
        }
    }

    // PUT /api/auth/currencies/{id}   { currencie_name }
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = Currency::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('السجل غير موجود.', 404);

        $data = $this->validated($r, $row->id);

        try {
            $exists = Currency::where('entity_id', $eid)
                ->whereRaw('LOWER(currencie_name) = ?', [mb_strtolower($data['currencie_name'])])
                ->where('id', '!=', $row->id)
                ->exists();

            if ($exists) {
                return $this->fail('اسم العملة موجود مسبقاً في نفس الجهة.', 422);
            }

            $row->fill($data)->save();

            return $this->ok($this->pagePayload([ $this->serialize($row) ]), 'تم تحديث العملة');
        } catch (\Throwable $e) {
            Log::error('Currency update failed: '.$e->getMessage(), ['trace'=>$e->getTraceAsString()]);
            return $this->fail('تعذر تعديل العملة.', 500, $e->getMessage());
        }
    }

    // DELETE /api/auth/currencies/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = Currency::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('السجل غير موجود.', 404);

        try {
            $row->delete();
            return $this->ok($this->pagePayload([]), 'تم حذف العملة');
        } catch (\Throwable $e) {
            $msg  = $e->getMessage();
            $code = str_contains($msg, 'Integrity constraint violation') ? 409 : 500;
            Log::error('Currency delete failed: '.$msg, ['trace'=>$e->getTraceAsString()]);
            return $this->fail('تعذر حذف العملة (قد تكون مستخدَمة في سجلات أخرى).', $code, $msg);
        }
    }

    // GET /api/auth/currencies/select  ← للكمبو فقط (بدون ترتيب/فلترة)
    public function select(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $list = Currency::where('entity_id', $eid)
            ->get(['id','currencie_name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->currencie_name])
            ->values();

        return $this->ok(['current_page' => 1, 'data' => $list]);
    }
}
