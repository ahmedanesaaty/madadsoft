<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\CurrencyCommission;
use App\Models\Currency;
use App\Models\Whatsapp\WhatsGroupLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class CurrencyCommissionCrudController extends Controller
{
    protected function entityIdForUser($user): int
    {
        return (int) ($user->current_team_id ?? $user->id);
    }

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

    protected function transformRow(CurrencyCommission $m): array
    {
        return [
            'id'                 => (int) $m->id,
            'entity_id'          => (int) $m->entity_id,
            'all_groups'         => (bool) $m->all_groups,
            'group_id'           => (int) $m->group_id,
            'group_label'        => $m->group_label,
            'transfer_type'      => (int) $m->transfer_type,
            'transfer_type_label'=> $m->transfer_type_label,
            'all_currencies'     => (bool) $m->all_currencies,
            'currency_id'        => (int) $m->currency_id,
            'currency_name'      => optional($m->currencyRel)->currencie_name,
            'amount_min'         => (string) $m->amount_min,
            'amount_max'         => (string) $m->amount_max,
            'amount_range_label' => $m->amount_range_label,
            'commission_amount'  => (string) $m->commission_amount,
            'is_active'          => (bool) $m->is_active,
            'created_at'         => optional($m->created_at)->toDateTimeString(),
            'updated_at'         => optional($m->updated_at)->toDateTimeString(),
        ];
    }

    /* =========================
            CRUD Actions
       ========================= */

    public function index(Request $r)
    {
        $eid     = $this->entityIdForUser($r->user());
        $perPage = (int) min(max((int) $r->integer('per_page', 25), 1), 100);

        $rows = CurrencyCommission::query()
            ->with(['currencyRel:id,currencie_name','groupRel:id,display_name,group_name'])
            ->where('entity_id', $eid)
            ->orderByDesc('id')
            ->select([
                'id','entity_id','all_groups','group_id','transfer_type',
                'all_currencies','currency_id','amount_min','amount_max',
                'commission_amount','is_active','created_at','updated_at',
            ])
            ->paginate($perPage);

        $payload = $this->pagePayload($rows);
        $payload['data'] = collect($rows->items())->map(fn($m) => $this->transformRow($m))->values();

        return $this->ok($payload);
    }

    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $m = CurrencyCommission::query()
            ->with(['currencyRel:id,currencie_name','groupRel:id,display_name,group_name'])
            ->where('entity_id', $eid)
            ->find($id);

        if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

        return $this->ok($this->transformRow($m));
    }

    public function store(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'all_groups'        => ['required','boolean'],
            'group_id'          => [
                Rule::requiredIf(fn() => (bool)!$r->boolean('all_groups')),
                'integer','min:1',
                Rule::exists((new WhatsGroupLink)->getTable(), 'id')->where(fn($q) => $q->where('entity_id',$eid)),
            ],
            'transfer_type'     => [
                Rule::requiredIf(fn() => (bool)!$r->boolean('all_groups')),
                'integer', Rule::in([1,2]),
            ],
            'all_currencies'    => ['required','boolean'],
            'currency_id'       => [
                Rule::requiredIf(fn() => (bool)!$r->boolean('all_currencies')),
                'integer','min:1',
                Rule::exists((new Currency)->getTable(), 'id')->where(fn($q) => $q->where('entity_id',$eid)),
            ],
            'amount_min'        => ['required','numeric'],
            'amount_max'        => ['required','numeric'],
            'commission_amount' => ['required','numeric'],
            'is_active'         => ['required','boolean'],
        ], [
            'group_id.required'      => 'اختر مجموعة.',
            'transfer_type.required' => 'اختر نوع المستند.',
            'currency_id.required'   => 'اختر العملة.',
        ]);

        $payload = [
            'entity_id'         => $eid,
            'all_groups'        => (bool) $data['all_groups'],
            'group_id'          => $r->boolean('all_groups')      ? 0 : (int) $data['group_id'],
            'transfer_type'     => $r->boolean('all_groups')      ? 0 : (int) $data['transfer_type'],
            'all_currencies'    => (bool) $data['all_currencies'],
            'currency_id'       => $r->boolean('all_currencies')  ? 0 : (int) $data['currency_id'],
            'amount_min'        => $data['amount_min'],
            'amount_max'        => $data['amount_max'],
            'commission_amount' => $data['commission_amount'],
            'is_active'         => (bool) $data['is_active'],
        ];

        try {
            $m = CurrencyCommission::create($payload)
                ->load(['currencyRel:id,currencie_name','groupRel:id,display_name,group_name']);
        } catch (QueryException $e) {
            if ($this->isUniqueViolation($e)) {
                return $this->fail(
                    'مكرر: يوجد سجل مطابق تمامًا لكل الحقول (المجموعة/النوع/العملة/النطاق/العمولة/الحالة).',
                    422,
                    ['duplicate_of' => $payload]
                );
            }
            throw $e;
        }

        return $this->ok($this->transformRow($m), 'تم الإنشاء', 201);
    }

    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $m   = CurrencyCommission::where('entity_id',$eid)->find($id);
        if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

        $data = $r->validate([
            'all_groups'        => ['sometimes','required','boolean'],
            'group_id'          => [
                Rule::requiredIf(fn() => $r->has('all_groups') ? (bool)!$r->boolean('all_groups') : (bool)!$m->all_groups),
                'integer','min:1',
                Rule::exists((new WhatsGroupLink)->getTable(), 'id')->where(fn($q) => $q->where('entity_id',$eid)),
            ],
            'transfer_type'     => [
                Rule::requiredIf(fn() => $r->has('all_groups') ? (bool)!$r->boolean('all_groups') : (bool)!$m->all_groups),
                'integer', Rule::in([1,2]),
            ],
            'all_currencies'    => ['sometimes','required','boolean'],
            'currency_id'       => [
                Rule::requiredIf(fn() => $r->has('all_currencies') ? (bool)!$r->boolean('all_currencies') : (bool)!$m->all_currencies),
                'integer','min:1',
                Rule::exists((new Currency)->getTable(), 'id')->where(fn($q) => $q->where('entity_id',$eid)),
            ],
            'amount_min'        => ['sometimes','required','numeric'],
            'amount_max'        => ['sometimes','required','numeric'],
            'commission_amount' => ['sometimes','required','numeric'],
            'is_active'         => ['sometimes','required','boolean'],
        ]);

        $allGroups     = array_key_exists('all_groups',$data)     ? (bool)$data['all_groups']     : (bool)$m->all_groups;
        $allCurrencies = array_key_exists('all_currencies',$data) ? (bool)$data['all_currencies'] : (bool)$m->all_currencies;

        $payload = [
            'entity_id'         => $eid,
            'all_groups'        => $allGroups,
            'group_id'          => $allGroups ? 0 : (int)($data['group_id'] ?? $m->group_id),
            'transfer_type'     => $allGroups ? 0 : (int)($data['transfer_type'] ?? $m->transfer_type),
            'all_currencies'    => $allCurrencies,
            'currency_id'       => $allCurrencies ? 0 : (int)($data['currency_id'] ?? $m->currency_id),
            'amount_min'        => array_key_exists('amount_min',$data)        ? $data['amount_min']        : $m->amount_min,
            'amount_max'        => array_key_exists('amount_max',$data)        ? $data['amount_max']        : $m->amount_max,
            'commission_amount' => array_key_exists('commission_amount',$data) ? $data['commission_amount'] : $m->commission_amount,
            'is_active'         => array_key_exists('is_active',$data)         ? (bool)$data['is_active']   : (bool)$m->is_active,
        ];

        try {
            $m->fill($payload)->save();
            $m->load(['currencyRel:id,currencie_name','groupRel:id,display_name,group_name']);
        } catch (QueryException $e) {
            if ($this->isUniqueViolation($e)) {
                return $this->fail(
                    'مكرر: يوجد سجل مطابق تمامًا لكل الحقول (المجموعة/النوع/العملة/النطاق/العمولة/الحالة).',
                    422,
                    ['duplicate_of' => $payload + ['id'=>$m->id]]
                );
            }
            throw $e;
        }

        return $this->ok($this->transformRow($m), 'تم التحديث');
    }

    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $m   = CurrencyCommission::where('entity_id',$eid)->find($id);
        if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

        $m->delete();
        return $this->ok(null, 'تم الحذف');
    }

    /* =========================
         كشف خطأ UNIQUE من القاعدة
       ========================= */
    protected function isUniqueViolation(QueryException $e): bool
    {
        $sqlState   = $e->errorInfo[0] ?? null;   // '23000' غالبًا
        $driverCode = $e->errorInfo[1] ?? null;   // MySQL: 1062
        $msg        = $e->getMessage();

        return $sqlState === '23000'
            || $driverCode === 1062               // MySQL duplicate
            || str_contains($msg, 'UNIQUE')
            || str_contains($msg, 'duplicate')
            || str_contains($msg, '2627')         // SQL Server unique
            || str_contains($msg, '2601');        // SQL Server unique
    }
}
