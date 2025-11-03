<?php

namespace App\Http\Controllers;

use App\Models\TblTargat;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\ComparisonType;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TblTargatApiController extends Controller
{
    /* ========= Helpers ========= */

    protected function entityIdForUser($user): int
    {
        // عدّل حسب نظامك إن كان عندك entity_id صريح على المستخدم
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

        // 👈 استخدم العلاقة الجديدة currencyRel بدلًا من currency
        $currRel  = $r->relationLoaded('currencyRel') ? $r->getRelation('currencyRel') : null;
        $currName = $r->all_currencies ? null : ($currRel?->currencie_name ?? $r->getAttribute('currency')); // fallback للنص القديم لو موجود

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

            // الحساب النصي انتهى استخدامه — نعيده للتوافق فقط (null دائمًا في النظام الجديد)
            'targatname'         => $r->targatname,
            'all_accounts'       => (bool) $r->all_accounts,

            'all_currencies'     => (bool) ($r->all_currencies ?? false),
            'currency_id'        => $r->currency_id,
            'currency_name'      => $currName,                 // اسم العملة من العلاقة
            'currency'           => $r->getAttribute('currency'), // نص قديم للتوافق

            'original_party'     => $r->original_party,
            'alternate_party'    => $r->alternate_party,
            'created_at'         => optional($r->created_at)->toDateTimeString(),
            'updated_at'         => optional($r->updated_at)->toDateTimeString(),
        ];
    }

    private function validated(Request $r, ?int $ignoreId = null): array
    {
        $eid = $this->entityIdForUser($r->user());

        // 1) تطبيع الفلاجز
        $r->merge([
            'all_accounts'   => $r->boolean('all_accounts'),
            'all_currencies' => $r->boolean('all_currencies'),
        ]);

        // 2) قواعد عامة (بدون إلزام targatname نهائيًا)
        $data = $r->validate([
            // المجموعة مطلوبة فقط إذا لم نفعل "كافة المجموعات"
            'wa_group_id'        => [
                Rule::requiredIf(fn () => ! $r->boolean('all_accounts')),
                'nullable','integer',
                // لو تحب تقييدها بالكيان الحالي:
                Rule::exists((new WhatsGroupLink)->getTable(), 'id')->where(fn($q) => $q->where('entity_id', $eid)),
            ],

            'operation_type'     => ['required', 'string', 'max:50'],
            'comparison_type_id' => ['required', 'integer', Rule::exists((new ComparisonType)->getTable(),'id')],
            'amount'             => ['required','numeric','min:0'],
            'amount_max'         => ['nullable','numeric','min:0'],

            // انتهى استخدامه — لا نلزمه أبدًا
            'targatname'         => ['nullable','string','max:255'],

            'all_accounts'       => ['sometimes','boolean'],

            // العملة: إما ID (العلاقة الجديدة) أو النص القديم — أو لا شيء إذا كافة العملات
            'currency_id'        => [
                'nullable','integer',
                Rule::exists((new Currency)->getTable(),'id')->where(fn($q) => $q->where('entity_id', $eid)),
                Rule::requiredIf(fn () => ! $r->boolean('all_currencies') && ! $r->filled('currency')),
            ],
            'currency'           => [
                'nullable','string','max:100',
                Rule::requiredIf(fn () => ! $r->boolean('all_currencies') && ! $r->filled('currency_id')),
            ],
            'all_currencies'     => ['sometimes','boolean'],

            'original_party'     => ['nullable','string','max:255'],
            'alternate_party'    => ['nullable','string','max:255'],
        ]);

        // 3) منطق نوع المقارنة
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

        // 4) محاذاة حسب "كافة ..."
        if (!empty($data['all_accounts'])) {
            $data['wa_group_id'] = null; // نخزن null ليمثل كافة المجموعات
            $data['targatname']  = null; // لا نستخدمه نهائياً
        }

        if (!empty($data['all_currencies'])) {
            $data['currency_id'] = null;
            $data['currency']    = null;
        } else {
            if (!empty($data['currency_id'])) {
                $data['currency'] = null; // اعتمد على العلاقة فقط
            } elseif (!empty($data['currency'])) {
                $data['currency_id'] = null; // توافق قديم
            }
        }

        return $data;
    }

    private function groupBelongsToEntity(int $entityId, ?int $groupId): bool
    {
        if (!$groupId) return true; // لو null (كافة المجموعات) نعتبره صحيح هنا
        return WhatsGroupLink::where('id', $groupId)->where('entity_id', $entityId)->exists();
    }

    private function checkUniqueness(int $entityId, array $data, ?int $ignoreId = null): ?string
    {
        $idRule = fn (Builder $q) => $ignoreId ? $q->where('id', '!=', $ignoreId) : $q;

        $allAcc = !empty($data['all_accounts']);
        $allCur = !empty($data['all_currencies']);

        $q = TblTargat::where('entity_id', $entityId)
            ->when(array_key_exists('wa_group_id', $data), fn($qq) => $qq->whereNull('wa_group_id'), fn($qq) => $qq)
            ->tap($idRule);

        // ربط group: null لكافة المجموعات — أو ID لمجموعة محددة
        if ($allAcc) {
            $q->whereNull('wa_group_id');
        } else {
            $q->where('wa_group_id', $data['wa_group_id']);
        }

        // نوع العملية
        $q->where('operation_type', $data['operation_type']);

        // العملة
        if ($allCur) {
            $q->where('all_currencies', true);
        } else {
            $q->where('all_currencies', false);
            if (!empty($data['currency_id'])) {
                $q->where('currency_id', $data['currency_id']);
            } else {
                $q->where('currency', $data['currency']); // توافق قديم
            }
        }

        // الحساب النصي انتهى — لا ندخله ضمن التفرد

        if ($q->exists()) {
            return 'يوجد سجل مطابق (المجموعة/نوع العملية/العملة).';
        }

        return null;
    }

    private function findOwned($user, $id): ?TblTargat
    {
        $eid = $this->entityIdForUser($user);
        return TblTargat::where('entity_id', $eid)->find($id);
    }

    /* ========= Comparison Types ========= */

    public function comparisonTypes(Request $r)
    {
        $rows = ComparisonType::orderBy('sort_order')
            ->get(['id','code','label_ar','label_en','sort_order'])
            ->values();

        return $this->ok(['current_page' => 1, 'data' => $rows]);
    }

    public function comparisonTypeOptions(Request $r)
    {
        $rows = ComparisonType::orderBy('sort_order')
            ->get(['id','label_ar'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->label_ar])
            ->values();

        return $this->ok(['current_page' => 1, 'data' => $rows]);
    }

    public function comparisonTypeSelect(Request $r)
    {
        $pairs = ComparisonType::orderBy('sort_order')->pluck('label_ar', 'id');
        return $this->ok(['current_page' => 1, 'data' => $pairs]);
    }

    /* ========= CRUD ========= */

    public function index(Request $r)
    {
        try {
            $eid = $this->entityIdForUser($r->user());

            $sort = $r->input('sort', 'id');
            $dir  = $r->input('dir', 'desc');
            $per  = (int) $r->input('per_page', 50);
            $all  = $r->boolean('all', false);

            $q = TblTargat::with([
                    'waGroup:id,display_name,account_name,currency',
                    'comparisonType:id,code,label_ar,label_en,sort_order',
                    // 👈 العلاقة الصحيحة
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

        // تحقق من ملكية المجموعة فقط إذا تم إرسالها
        if (! $this->groupBelongsToEntity($eid, $data['wa_group_id'] ?? null)) {
            return $this->fail('المجموعة المحددة لا تتبع نفس الجهة (entity).', 422);
        }

        $err = $this->checkUniqueness($eid, $data);
        if ($err) return $this->fail($err, 422);

        try {
            $row = TblTargat::create(array_merge($data, ['entity_id' => $eid]));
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

        $rows = WhatsGroupLink::where('entity_id', $eid)
            ->orderBy('display_name')
            ->get(['id','display_name','account_name','currency'])
            ->map(fn ($g) => [
                'id'           => $g->id,
                'display_name' => $g->display_name,
                'account_name' => $g->account_name,
                'currency'     => $g->currency,
            ])->values();

        return $this->ok(['current_page' => 1, 'data' => $rows]);
    }

    // قديم - أبقيته لو واجهات قديمة تحتاجه
    public function accountOptions(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $gid = (int) $r->input('wa_group_id');

        $q = WhatsGroupLink::where('entity_id', $eid)
            ->whereNotNull('account_name')->where('account_name','!=','');

        if ($gid) $q->where('id', $gid);

        $list = $q->distinct()->orderBy('account_name')->limit(200)->pluck('account_name');

        return $this->ok(['current_page' => 1, 'data' => $list->values()]);
    }

    // قديم - عملات من جدول المجموعات (للتوافق)
    public function currencyOptions(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());
        $gid = (int) $r->input('wa_group_id');

        $q = WhatsGroupLink::where('entity_id', $eid)
            ->whereNotNull('currency')->where('currency','!=','');

        if ($gid) $q->where('id', $gid);

        $list = $q->distinct()->orderBy('currency')->limit(200)->pluck('currency');

        return $this->ok(['current_page' => 1, 'data' => $list->values()]);
    }

    /* ========= NEW: إدارة العملات من جدول currencies ========= */

    // GET /api/auth/wa/currencies?search=ريال&per=50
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
            // منع التكرار داخل الكيان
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

    // PUT /api/auth/wa/currencies/{id}  { "currencie_name": "اسم جديد" }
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

    // DELETE /api/auth/wa/currencies/{id}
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
