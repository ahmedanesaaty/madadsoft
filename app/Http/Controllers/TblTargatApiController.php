<?php

namespace App\Http\Controllers;

use App\Models\TblTargat;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\ComparisonType;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TblTargatApiController extends Controller
{
    /* ========= Helpers ========= */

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
        if (method_exists($rows, 'currentPage')) {
            return [
                'current_page' => (int) $rows->currentPage(),
                'data'         => collect($rows->items())->values(),
            ];
        }

        return [
            'current_page' => $fallbackPage,
            'data'         => collect($rows)->values(),
        ];
    }

    private function amountRuleLabel(?string $code, $amount, $amountMax): string
    {
        if (!is_numeric($amount)) return '-';

        $a = number_format((float)$amount, 3);
        if ($code === 'between' && is_numeric($amountMax)) {
            $b = number_format((float)$amountMax, 3);
            return "بين {$a} و {$b}";
        }

        return match ($code) {
            'gt' => "أكبر من {$a}",
            'lt' => "أقل من {$a}",
            'eq' => "يساوي {$a}",
            default => (string) $a,
        };
    }

    private function serialize(TblTargat $r): array
    {
        $group = $r->relationLoaded('waGroup') ? $r->waGroup : null;
        $ctype = $r->relationLoaded('comparisonType') ? $r->comparisonType : null;

        $currRel  = $r->relationLoaded('currencyRel') ? $r->getRelation('currencyRel') : null;
        $currName = $r->all_currencies ? null : ($currRel?->currencie_name ?? $r->getAttribute('currency'));

        return [
            'id'                 => $r->id,
            'entity_id'          => $r->entity_id,

            'wa_group_id'        => $r->wa_group_id,
            'wa_group'           => $group ? [
                'id'           => $group->id,
                'display_name' => $group->display_name,
                'account_name' => $group->account_name,
                'currency'     => $group->currency,
            ] : null,

            'operation_type'     => $r->operation_type,
            'comparison_type_id' => $r->comparison_type_id,
            'comparison_type'    => $ctype ? [
                'id'        => $ctype->id,
                'code'      => $ctype->code,
                'label_ar'  => $ctype->label_ar,
                'label_en'  => $ctype->label_en,
                'sort'      => $ctype->sort_order,
            ] : null,

            'amount'             => $r->amount,
            'amount_max'         => $r->amount_max,
            'amount_rule_label'  => $this->amountRuleLabel($ctype?->code, $r->amount, $r->amount_max),

            'targatname'         => $r->targatname,
            'all_accounts'       => (bool) $r->all_accounts,

            'all_currencies'     => (bool) ($r->all_currencies ?? false),
            'currency_id'        => $r->currency_id,
            'currency_name'      => $currName,
            'currency'           => $r->getAttribute('currency'),

            'original_party'     => $r->original_party,
            'alternate_party'    => $r->alternate_party,
            'created_at'         => optional($r->created_at)->toDateTimeString(),
            'updated_at'         => optional($r->updated_at)->toDateTimeString(),
        ];
    }

    private function validated(Request $r, ?int $ignoreId = null): array
    {
        $eid = $this->entityIdForUser($r->user());

        // تطبيع الفلاجز
        $allAcc = $r->boolean('all_accounts');
        $allCur = $r->boolean('all_currencies');

        $r->merge([
            'all_accounts'   => $allAcc,
            'all_currencies' => $allCur,
        ]);

        // إسقاط الحقول المتعارضة قبل التحقق
        if ($allAcc) {
            $r->merge(['wa_group_id' => null]);
        }
        if ($allCur) {
            $r->merge(['currency_id' => null, 'currency' => null]);
        }

        // قواعد التحقق
        $data = $r->validate([
            'wa_group_id'        => [
                'exclude_if:all_accounts,true',
                Rule::requiredIf(fn () => ! $r->boolean('all_accounts')),
                'nullable','integer',
                Rule::exists((new WhatsGroupLink)->getTable(), 'id')->where(fn($q) => $q->where('entity_id', $eid)),
            ],
            'operation_type'     => ['required', 'string', 'max:50'],
            'comparison_type_id' => ['required', 'integer', Rule::exists((new ComparisonType)->getTable(),'id')],
            'amount'             => ['required','numeric','min:0'],
            'amount_max'         => ['nullable','numeric','min:0'],

            'targatname'         => ['nullable','string','max:255'],
            'all_accounts'       => ['sometimes','boolean'],

            'currency_id'        => [
                'exclude_if:all_currencies,true',
                'nullable','integer',
                Rule::exists((new Currency)->getTable(),'id')->where(fn($q) => $q->where('entity_id', $eid)),
                Rule::requiredIf(fn () => ! $r->boolean('all_currencies') && ! $r->filled('currency')),
            ],
            'currency'           => [
                'exclude_if:all_currencies,true',
                'nullable','string','max:100',
                Rule::requiredIf(fn () => ! $r->boolean('all_currencies') && ! $r->filled('currency_id')),
            ],
            'all_currencies'     => ['sometimes','boolean'],

            'original_party'     => ['nullable','string','max:255'],
            'alternate_party'    => ['nullable','string','max:255'],
        ]);

        // منطق نوع المقارنة
        $ctype = ComparisonType::find($data['comparison_type_id']);
        if (! $ctype) {
            throw ValidationException::withMessages(['comparison_type_id' => 'نوع المقارنة غير موجود.']);
        }

        if ($ctype->code === 'between') {
            if (!array_key_exists('amount_max', $data) || $data['amount_max'] === null) {
                throw ValidationException::withMessages(['amount_max' => 'عند اختيار "بين" يجب إرسال (amount_max).']);
            }
            if ((float)$data['amount_max'] < (float)$data['amount']) {
                throw ValidationException::withMessages(['amount_max' => 'يجب أن يكون (إلى) أكبر من أو يساوي (من).']);
            }
        } else {
            $data['amount_max'] = null;
        }

        // محاذاة نهائية حسب "كافة ..."
        if ($allAcc) {
            $data['wa_group_id'] = null;
            $data['targatname']  = null;
        }
        if ($allCur) {
            $data['currency_id'] = null;
            $data['currency']    = null;
        } else {
            if (!empty($data['currency_id'])) {
                $data['currency'] = null;
            } elseif (!empty($data['currency'])) {
                $data['currency_id'] = null;
            }
        }

        return $data;
    }

    private function groupBelongsToEntity(int $entityId, ?int $groupId): bool
    {
        if (!$groupId) return true; // كافة المجموعات
        return WhatsGroupLink::where('id', $groupId)->where('entity_id', $entityId)->exists();
    }

    /**
     * ✅ التفرد الآن يشمل:
     * - نطاق المجموعة/كافة المجموعات
     * - نوع العملية
     * - نطاق العملة/كافة العملات
     * - نوع المقارنة comparison_type_id
     * - المبالغ: amount و amount_max (إن وُجد)
     *
     * بالتالي: اختلاف أي رقم => يسمح بالإضافة. تطابق جميعها => يمنع التكرار.
     */
    private function checkUniqueness(int $entityId, array $data, ?int $ignoreId = null): ?string
    {
        $idRule = fn (Builder $q) => $ignoreId ? $q->where('id', '!=', $ignoreId) : $q;

        $allAcc = !empty($data['all_accounts']);
        $allCur = !empty($data['all_currencies']);

        $q = TblTargat::where('entity_id', $entityId)->tap($idRule);

        // المجموعة / كافة المجموعات
        if ($allAcc) {
            $q->whereNull('wa_group_id');
        } else {
            $q->where('wa_group_id', $data['wa_group_id'] ?? null);
        }

        // نوع العملية
        $q->where('operation_type', $data['operation_type']);

        // نطاق العملة
        if ($allCur) {
            $q->where('all_currencies', true);
        } else {
            $q->where('all_currencies', false);
            if (!empty($data['currency_id'])) {
                $q->where('currency_id', $data['currency_id']);
            } elseif (!empty($data['currency'])) {
                $q->where('currency', $data['currency']);
            } else {
                $q->whereNull('currency_id')->whereNull('currency');
            }
        }

        // نوع المقارنة
        $q->where('comparison_type_id', $data['comparison_type_id']);

        // المبالغ — التطابق التام فقط يُعدّ مكررًا
        $q->where('amount', $data['amount']);
        if (array_key_exists('amount_max', $data) && $data['amount_max'] !== null) {
            $q->where('amount_max', $data['amount_max']);
        } else {
            $q->whereNull('amount_max');
        }

        return $q->exists()
            ? 'يوجد سجل مطابق بنفس الأرقام (المجموعة/العملة/نوع العملية/نوع المقارنة/المبالغ).'
            : null;
    }

    private function findOwned($user, $id): ?TblTargat
    {
        $eid = $this->entityIdForUser($user);
        return TblTargat::where('entity_id', $eid)->find($id);
    }

    private function idemKey(Request $r): ?string
    {
        $k = trim((string) ($r->header('Idempotency-Key') ?? ''));
        return $k === '' ? null : $k;
    }

    /* ========= Comparison Types ========= */

    public function comparisonTypes(Request $r)
    {
        $rows = Cache::remember('cmp-types:v1', 300, function () {
            return ComparisonType::orderBy('sort_order')
                ->get(['id','code','label_ar','label_en','sort_order'])
                ->values();
        });

        return $this->ok(['current_page' => 1, 'data' => $rows]);
    }

    public function comparisonTypeOptions(Request $r)
    {
        $rows = Cache::remember('cmp-types:opts:v1', 300, function () {
            return ComparisonType::orderBy('sort_order')
                ->get(['id','label_ar'])
                ->map(fn ($c) => ['id' => $c->id, 'name' => $c->label_ar])
                ->values();
        });

        return $this->ok(['current_page' => 1, 'data' => $rows]);
    }

    public function comparisonTypeSelect(Request $r)
    {
        $pairs = Cache::remember('cmp-types:select:v1', 300, function () {
            return ComparisonType::orderBy('sort_order')->pluck('label_ar', 'id');
        });

        return $this->ok(['current_page' => 1, 'data' => $pairs]);
    }

    /* ========= CRUD ========= */

    public function index(Request $r)
    {
        try {
            $eid = $this->entityIdForUser($r->user());

            if (TblTargat::where('entity_id', $eid)->limit(1)->count() === 0) {
                return $this->ok(['current_page' => 1, 'data' => []], 'لا توجد سجلات');
            }

            $sort = $r->input('sort', 'id');
            $dir  = $r->input('dir', 'desc');
            $per  = (int) $r->input('per_page', 50);
            $all  = $r->boolean('all', false);

            $q = TblTargat::with([
                    'waGroup:id,display_name,account_name,currency',
                    'comparisonType:id,code,label_ar,label_en,sort_order',
                    'currencyRel:id,currencie_name',
                ])
                ->where('entity_id', $eid)
                ->orderBy($sort, $dir);

            $rows = $all ? $q->get() : $q->paginate($per);

            $mapped = $rows instanceof \Illuminate\Contracts\Pagination\Paginator
                ? collect($rows->items())->map(fn ($r) => $this->serialize($r))->values()
                : collect($rows)->map(fn ($r) => $this->serialize($r))->values();

            return $this->ok([
                'current_page' => $rows instanceof \Illuminate\Contracts\Pagination\Paginator ? (int) $rows->currentPage() : 1,
                'data'         => $mapped,
            ]);
        } catch (\Throwable $e) {
            Log::error('TblTargat index failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->fail('تعذر جلب السجلات.', 500, $e->getMessage());
        }
    }

    public function show(Request $r, int $id)
    {
        $row = $this->findOwned($r->user(), $id);
        if (! $row) return $this->fail('السجل غير موجود.', 404);

        $row->load(
            'waGroup:id,display_name,account_name,currency',
            'comparisonType:id,code,label_ar,label_en,sort_order',
            'currencyRel:id,currencie_name'
        );

        return $this->ok($this->pagePayload(collect([$this->serialize($row)])));
    }

    public function store(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());
        $data = $this->validated($r);

        if (! $this->groupBelongsToEntity($eid, $data['wa_group_id'] ?? null)) {
            return $this->fail('المجموعة المحددة لا تتبع نفس الجهة (entity).', 422);
        }

        $err = $this->checkUniqueness($eid, $data);
        if ($err) return $this->fail($err, 422);

        // Idempotency
        $idem = $this->idemKey($r);
        if ($idem) {
            $cacheKey = "idem:tbltargat:{$eid}:{$idem}";
            if ($existingId = Cache::get($cacheKey)) {
                $row = $this->findOwned($r->user(), (int)$existingId);
                if ($row) {
                    $row->load(
                        'waGroup:id,display_name,account_name,currency',
                        'comparisonType:id,code,label_ar,label_en,sort_order',
                        'currencyRel:id,currencie_name'
                    );
                    return $this->ok(
                        $this->pagePayload(collect([$this->serialize($row)])),
                        'تمت معالجة الطلب سابقًا — أعيدت نفس النتيجة'
                    );
                }
            }
        }

        try {
            $row = TblTargat::create(array_merge($data, ['entity_id' => $eid]));

            if ($idem ?? false) {
                Cache::put("idem:tbltargat:{$eid}:{$idem}", $row->id, now()->addMinutes(10));
            }

            $row->load(
                'waGroup:id,display_name,account_name,currency',
                'comparisonType:id,code,label_ar,label_en,sort_order',
                'currencyRel:id,currencie_name'
            );

            return $this->ok($this->pagePayload(collect([$this->serialize($row)])), 'تم إنشاء السجل', 201);
        } catch (\Throwable $e) {
            Log::error('TblTargat store failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->fail('تعذر إنشاء السجل. تحقق من القيم أو القيود.', 500, $e->getMessage());
        }
    }

    public function update(Request $r, int $id)
    {
        $row  = $this->findOwned($r->user(), $id);
        if (! $row) return $this->fail('السجل غير موجود.', 404);

        $eid  = $this->entityIdForUser($r->user());
        $data = $this->validated($r, $row->id);

        if (! $this->groupBelongsToEntity($eid, $data['wa_group_id'] ?? null)) {
            return $this->fail('المجموعة المحددة لا تتبع نفس الجهة (entity).', 422);
        }

        $err = $this->checkUniqueness($eid, $data, $row->id);
        if ($err) return $this->fail($err, 422);

        try {
            $row->fill($data)->save();
            $row->load(
                'waGroup:id,display_name,account_name,currency',
                'comparisonType:id,code,label_ar,label_en,sort_order',
                'currencyRel:id,currencie_name'
            );

            return $this->ok($this->pagePayload(collect([$this->serialize($row)])), 'تم تحديث السجل');
        } catch (\Throwable $e) {
            Log::error('TblTargat update failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->fail('تعذر تعديل السجل.', 500, $e->getMessage());
        }
    }

    public function destroy(Request $r, int $id)
    {
        $row = $this->findOwned($r->user(), $id);
        if (! $row) return $this->fail('السجل غير موجود.', 404);

        try {
            $row->delete();
            return $this->ok($this->pagePayload(collect([])), 'تم حذف السجل');
        } catch (\Throwable $e) {
            Log::error('TblTargat delete failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->fail('تعذر حذف السجل.', 500, $e->getMessage());
        }
    }

    /* ========= Helpers endpoints ========= */

    public function groups(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $rows = Cache::remember("groups:e{$eid}:v1", 120, function () use ($eid) {
            return WhatsGroupLink::where('entity_id', $eid)
                ->orderBy('display_name')
                ->get(['id','display_name','account_name','currency'])
                ->map(fn ($g) => [
                    'id'           => $g->id,
                    'display_name' => $g->display_name,
                    'account_name' => $g->account_name,
                    'currency'     => $g->currency,
                ])->values();
        });

        return $this->ok(['current_page' => 1, 'data' => $rows]);
    }

    public function accountOptions(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $gid = (int) $r->input('wa_group_id');

        $key = "accopts:e{$eid}:g{$gid}:v1";
        $list = Cache::remember($key, 120, function () use ($eid, $gid) {
            $q = WhatsGroupLink::where('entity_id', $eid)
                ->whereNotNull('account_name')->where('account_name','!=','');

            if ($gid) $q->where('id', $gid);

            return $q->distinct()->orderBy('account_name')->limit(200)->pluck('account_name')->values();
        });

        return $this->ok(['current_page' => 1, 'data' => $list]);
    }

    public function currencyOptions(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $gid = (int) $r->input('wa_group_id');

        $key = "curopts:e{$eid}:g{$gid}:v1";
        $list = Cache::remember($key, 120, function () use ($eid, $gid) {
            $q = WhatsGroupLink::where('entity_id', $eid)
                ->whereNotNull('currency')->where('currency','!=','');

            if ($gid) $q->where('id', $gid);

            return $q->distinct()->orderBy('currency')->limit(200)->pluck('currency')->values();
        });

        return $this->ok(['current_page' => 1, 'data' => $list]);
    }

    /* ========= NEW: إدارة العملات من جدول currencies ========= */

    public function currencies(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $q   = trim((string) $r->input('search', ''));
        $per = (int) $r->input('per', 50);
        $all = $r->boolean('all', false);

        $query = Currency::where('entity_id', $eid)
            ->when($q !== '', fn ($qq) => $qq->where('currencie_name', 'like', "%{$q}%"))
            ->orderBy('currencie_name');

        $rows = $all ? $query->get(['id','currencie_name']) : $query->paginate($per, ['id','currencie_name']);

        $data = $rows instanceof \Illuminate\Contracts\Pagination\Paginator
            ? collect($rows->items())->map(fn ($c) => ['id' => $c->id, 'name' => $c->currencie_name])->values()
            : collect($rows)->map(fn ($c) => ['id' => $c->id, 'name' => $c->currencie_name])->values();

        return $this->ok([
            'current_page' => $rows instanceof \Illuminate\Contracts\Pagination\Paginator ? (int) $rows->currentPage() : 1,
            'data'         => $data,
        ]);
    }

    public function currencyStore(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $data = $r->validate([
            'currencie_name' => ['required','string','max:100'],
        ]);

        try {
            $existingId = Currency::where('entity_id', $eid)
                ->where('currencie_name', $data['currencie_name'])
                ->value('id');

            $row = $existingId ? Currency::find($existingId)
                : Currency::create(['entity_id' => $eid, 'currencie_name' => $data['currencie_name']]);

            return $this->ok($this->pagePayload(collect([[ 'id' => $row->id, 'name' => $row->currencie_name ]])), 'تم إضافة العملة', 201);
        } catch (\Throwable $e) {
            Log::error('Currency store failed: '.$e->getMessage());
            return $this->fail('فشل حفظ العملة.', 500, $e->getMessage());
        }
    }

    public function currencyUpdate(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = Currency::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('العملة غير موجودة.', 404);

        $data = $r->validate([
            'currencie_name' => ['required','string','max:100'],
        ]);

        try {
            $dup = Currency::where('entity_id', $eid)
                ->where('currencie_name', $data['currencie_name'])
                ->where('id', '!=', $row->id)
                ->exists();

            if ($dup) return $this->fail('يوجد عملة بنفس الاسم.', 422);

            $row->currencie_name = $data['currencie_name'];
            $row->save();

            return $this->ok($this->pagePayload(collect([[ 'id' => $row->id, 'name' => $row->currencie_name ]])), 'تم تعديل العملة');
        } catch (\Throwable $e) {
            Log::error('Currency update failed: '.$e->getMessage());
            return $this->fail('فشل تعديل العملة.', 500, $e->getMessage());
        }
    }

    public function currencyDestroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = Currency::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('العملة غير موجودة.', 404);

        try {
            $row->delete();
            return $this->ok($this->pagePayload(collect([])), 'تم حذف العملة');
        } catch (\Throwable $e) {
            Log::error('Currency delete failed: '.$e->getMessage());
            return $this->fail('تعذر حذف العملة (قد تكون مستخدمة).', 500, $e->getMessage());
        }
    }

    /* ========= Debug ========= */

    public function whoAmI(Request $r)
    {
        $u = $r->user();
        return $this->ok([
            'user_id'           => $u->id ?? null,
            'entity_id_on_user' => $u->entity_id ?? null,
            'current_team_id'   => $u->current_team_id ?? null,
            'effective_entity'  => $this->entityIdForUser($u),
        ]);
    }

    public function scanEntities(Request $r)
    {
        $agg = TblTargat::selectRaw('entity_id, COUNT(*) as cnt')
            ->groupBy('entity_id')
            ->orderByDesc('cnt')
            ->get();
        return $this->ok(['current_page'=>1,'data'=>$agg]);
    }
}
