<?php

namespace App\Http\Controllers;

use App\Models\TblAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class TblAccountApiController extends Controller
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
            'error'   => [
                'message' => $msg,
                'detail'  => $error,
            ],
        ], $code);
    }

    protected function pagePayload($rows, int $fallbackPage = 1): array
    {
        return [
            'current_page' => $fallbackPage,
            'data'         => collect($rows)->values(),
        ];
    }

    protected function serialize(TblAccount $a): array
    {
        return [
            'id'           => $a->id,
            'entity_id'    => $a->entity_id,
            'account_name' => $a->account_name,
            'note'         => $a->note,
            'active'       => (bool) $a->active,
            'created_at'   => optional($a->created_at)->toDateTimeString(),
            'updated_at'   => optional($a->updated_at)->toDateTimeString(),
        ];
    }

    protected function validated(Request $r, ?int $ignoreId = null): array
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'account_name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('tbl_accounts', 'account_name')
                    ->where(fn ($q) => $q->where('entity_id', $eid))
                    ->ignore($ignoreId),
            ],
            'note'   => ['nullable', 'string', 'max:1000'],
            'active' => ['sometimes', 'boolean'],
        ], [
            'account_name.required' => 'اسم الحساب مطلوب.',
            'account_name.unique'   => 'اسم الحساب موجود مسبقاً في نفس الجهة.',
        ]);

        // تنسيق القيم
        $data['account_name'] = trim((string) $data['account_name']);
        $data['note'] = isset($data['note'])
            ? trim((string) $data['note'])
            : null;

        // لو ما أرسل active نخليه true افتراضياً
        if (! array_key_exists('active', $data)) {
            $data['active'] = true;
        } else {
            $data['active'] = (bool) $data['active'];
        }

        return $data;
    }

    /* ===== Endpoints (بدون فرز/فلترة/تقسيم) ===== */

    // GET /api/auth/accounts
    public function index(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());

        $rows = TblAccount::where('entity_id', $eid)->get();

        $mapped = collect($rows)
            ->map(fn ($a) => $this->serialize($a))
            ->values();

        return $this->ok([
            'current_page' => 1,
            'data'         => $mapped,
        ]);
    }

    // GET /api/auth/accounts/{id}
    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $row = TblAccount::where('entity_id', $eid)->find($id);

        if (! $row) {
            return $this->fail('السجل غير موجود.', 404);
        }

        return $this->ok(
            $this->pagePayload([$this->serialize($row)])
        );
    }

    // POST /api/auth/accounts   { account_name, note?, active? }
    public function store(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());
        $data = $this->validated($r);

        try {
            // فحص يدوي Case-insensitive للاحتياط
            $exists = TblAccount::where('entity_id', $eid)
                ->whereRaw('LOWER(account_name) = ?', [mb_strtolower($data['account_name'])])
                ->exists();

            if ($exists) {
                return $this->fail('اسم الحساب موجود مسبقاً في نفس الجهة.', 422);
            }

            $row = TblAccount::create([
                'entity_id'    => $eid,
                'account_name' => $data['account_name'],
                'note'         => $data['note'],
                'active'       => $data['active'],
            ]);

            return $this->ok(
                $this->pagePayload([$this->serialize($row)]),
                'تم إنشاء الحساب',
                201
            );
        } catch (\Throwable $e) {
            Log::error(
                'Account store failed: '.$e->getMessage(),
                ['trace' => $e->getTraceAsString()]
            );

            return $this->fail(
                'تعذر إنشاء الحساب.',
                500,
                $e->getMessage()
            );
        }
    }

    // PUT /api/auth/accounts/{id}   { account_name, note?, active? }
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $row = TblAccount::where('entity_id', $eid)->find($id);

        if (! $row) {
            return $this->fail('السجل غير موجود.', 404);
        }

        $data = $this->validated($r, $row->id);

        try {
            // فحص Case-insensitive مع استثناء نفس السجل
            $exists = TblAccount::where('entity_id', $eid)
                ->whereRaw('LOWER(account_name) = ?', [mb_strtolower($data['account_name'])])
                ->where('id', '!=', $row->id)
                ->exists();

            if ($exists) {
                return $this->fail('اسم الحساب موجود مسبقاً في نفس الجهة.', 422);
            }

            $row->fill($data)->save();

            return $this->ok(
                $this->pagePayload([$this->serialize($row)]),
                'تم تحديث الحساب'
            );
        } catch (\Throwable $e) {
            Log::error(
                'Account update failed: '.$e->getMessage(),
                ['trace' => $e->getTraceAsString()]
            );

            return $this->fail(
                'تعذر تعديل الحساب.',
                500,
                $e->getMessage()
            );
        }
    }

    // DELETE /api/auth/accounts/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $row = TblAccount::where('entity_id', $eid)->find($id);

        if (! $row) {
            return $this->fail('السجل غير موجود.', 404);
        }

        try {
            $row->delete();

            return $this->ok(
                $this->pagePayload([]),
                'تم حذف الحساب'
            );
        } catch (\Throwable $e) {
            $msg  = $e->getMessage();
            $code = str_contains($msg, 'Integrity constraint violation')
                ? 409
                : 500;

            Log::error(
                'Account delete failed: '.$msg,
                ['trace' => $e->getTraceAsString()]
            );

            return $this->fail(
                'تعذر حذف الحساب (قد يكون مستخدَماً في سجلات أخرى).',
                $code,
                $msg
            );
        }
    }

    // GET /api/auth/accounts/select  ← للكمبو فقط
    public function select(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $list = TblAccount::where('entity_id', $eid)
            ->where('active', true) // فقط المفعّلين للكمبو
            ->get(['id', 'account_name', 'note'])
            ->map(fn ($a) => [
                'id'   => $a->id,
                'name' => $a->account_name,
                'note' => $a->note,
            ])
            ->values();

        return $this->ok([
            'current_page' => 1,
            'data'         => $list,
        ]);
    }
}
