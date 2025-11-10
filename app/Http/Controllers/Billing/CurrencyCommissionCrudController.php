<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\CurrencyCommission;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CurrencyCommissionCrudController extends Controller
{
    /* =========================
                Helpers
       ========================= */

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

    protected function pagePayload($items, int $perPage, int $total)
    {
        return [
            'current_page' => 1,
            'per_page'     => $perPage,
            'total'        => $total,
            'data'         => collect($items)->values(),
        ];
    }

    protected function transformRow(CurrencyCommission $m): array
    {
        return [
            'id'                  => (int) $m->id,
            'entity_id'           => (int) $m->entity_id,
            'all_groups'          => (bool) $m->all_groups,
            'group_id'            => (int) $m->group_id,
            'group_label'         => $m->group_label,
            'transfer_type'       => (int) $m->transfer_type,
            'transfer_type_label' => $m->transfer_type_label,
            'all_currencies'      => (bool) $m->all_currencies,
            'currency_id'         => (int) $m->currency_id,
            'currency_name'       => optional($m->currencyRel)->currencie_name,
            'amount_min'          => (string) $m->amount_min,
            'amount_max'          => (string) $m->amount_max,
            'amount_range_label'  => $m->amount_range_label,
            'commission_amount'   => (string) $m->commission_amount,
            'is_active'           => (bool) $m->is_active,
            'created_at'          => optional($m->created_at)->toDateTimeString(),
            'updated_at'          => optional($m->updated_at)->toDateTimeString(),
        ];
    }

    /* ========= Mutex & Anti-Repeat لكل كيان ========= */

    protected function acquireEntityFsLock(int $eid, int $timeoutMs = 2000)
    {
        $dir = storage_path('app/locks');
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        $path = $dir . DIRECTORY_SEPARATOR . "currency_commissions_{$eid}.lock";
        $fh = @fopen($path, 'c');
        if ($fh === false) return null;

        $start = microtime(true);
        do {
            if (@flock($fh, LOCK_EX | LOCK_NB)) {
                return ['h' => $fh, 'p' => $path];
            }
            usleep(50_000); // 50ms
        } while (((microtime(true) - $start) * 1000) < $timeoutMs);

        @fclose($fh);
        return null;
    }

    protected function releaseEntityFsLock($lock): void
    {
        if ($lock && isset($lock['h'])) {
            @flock($lock['h'], LOCK_UN);
            @fclose($lock['h']);
        }
    }

    protected function isRapidRepeat(int $eid, string $sig, int $windowMs = 600): bool
    {
        $dir = storage_path('app/locks');
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        $path = $dir . DIRECTORY_SEPARATOR . "cc_recent_{$eid}.json";

        $now = (int) floor(microtime(true) * 1000);
        $last = @file_get_contents($path);
        $obj = $last ? @json_decode($last, true) : null;

        if ($obj && ($obj['sig'] ?? '') === $sig && ($now - (int)($obj['ts'] ?? 0)) < $windowMs) {
            return true;
        }
        @file_put_contents($path, json_encode(['sig' => $sig, 'ts' => $now]));
        return false;
    }

    /* =========================
            CRUD Actions
       ========================= */

    public function index(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());

        $sig = sha1(json_encode([
            'r'   => 'index',
            'eid' => $eid,
            'per_page'      => $r->input('per_page', null),
            'all_groups'    => $r->input('all_groups', null),
            'group_id'      => $r->input('group_id', null),
            'transfer_type' => $r->input('transfer_type', null),
            'all_currencies'=> $r->input('all_currencies', null),
            'currency_id'   => $r->input('currency_id', null),
            'is_active'     => $r->input('is_active', null),
        ], JSON_UNESCAPED_UNICODE));

        if ($this->isRapidRepeat($eid, $sig)) {
            return $this->fail('تم تجاهل التكرار السريع لنفس الطلب.', 429);
        }

        $lock = $this->acquireEntityFsLock($eid);
        if (!$lock) {
            return $this->fail('يوجد طلب آخر قيد المعالجة لهذا الكيان. حاول لاحقًا.', 429);
        }

        try {
            // تحقق خفيف جدًا (بدون شروط مقيّدة)
            $in = $r->validate([
                'per_page'        => ['sometimes','integer','min:1','max:100'],
                'all_groups'      => ['sometimes','boolean'],
                'group_id'        => ['sometimes','integer'],
                'transfer_type'   => ['sometimes','integer'], // 0/1/2
                'all_currencies'  => ['sometimes','boolean'],
                'currency_id'     => ['sometimes','integer'],
                'is_active'       => ['sometimes','boolean'],
            ]);

            $q = CurrencyCommission::query()->where('entity_id', $eid);

            if (array_key_exists('all_groups', $in) && $in['all_groups']) {
                $q->where('all_groups', 1);
            }
            if (array_key_exists('group_id', $in)) {
                $q->where('group_id', (int)$in['group_id']);
            }
            if (array_key_exists('transfer_type', $in)) {
                $q->where('transfer_type', (int)$in['transfer_type']); // يدعم 0/1/2
            }
            if (array_key_exists('all_currencies', $in) && $in['all_currencies']) {
                $q->where('all_currencies', 1);
            }
            if (array_key_exists('currency_id', $in)) {
                $q->where('currency_id', (int)$in['currency_id']);
            }
            if (array_key_exists('is_active', $in)) {
                $q->where('is_active', (bool)$in['is_active']);
            }

            $hasAny = (clone $q)->select('id')->limit(1)->exists();
            if (!$hasAny) {
                return $this->ok([
                    'current_page' => 1,
                    'per_page'     => 0,
                    'total'        => 0,
                    'data'         => [],
                ], 'لا توجد بيانات.');
            }

            $selectCols = [
                'id','entity_id','all_groups','group_id','transfer_type',
                'all_currencies','currency_id','amount_min','amount_max',
                'commission_amount','is_active','created_at','updated_at',
            ];

            $q->with(['currencyRel:id,currencie_name','groupRel:id,display_name,group_name'])
              ->select($selectCols)
              ->orderByDesc('id');

            if (array_key_exists('per_page', $in)) {
                $rows = $q->paginate((int)$in['per_page']);
                $payload = [
                    'current_page' => (int) $rows->currentPage(),
                    'per_page'     => (int) $rows->perPage(),
                    'total'        => (int) $rows->total(),
                    'data'         => collect($rows->items())->map(fn($m) => $this->transformRow($m))->values(),
                ];
                return $this->ok($payload, 'تم الجلب');
            }

            $all = $q->get();
            $items = $all->map(fn($m) => $this->transformRow($m))->values();
            $count = $items->count();

            return $this->ok($this->pagePayload($items, $count, $count), 'تم الجلب');
        } finally {
            $this->releaseEntityFsLock($lock);
        }
    }

    public function show(Request $r, int $id)
    {
        $eid  = $this->entityIdForUser($r->user());

        $sig = sha1(json_encode(['r'=>'show','eid'=>$eid,'id'=>$id]));
        if ($this->isRapidRepeat($eid, $sig)) {
            return $this->fail('تم تجاهل التكرار السريع لنفس الطلب.', 429);
        }

        $lock = $this->acquireEntityFsLock($eid);
        if (!$lock) {
            return $this->fail('يوجد طلب آخر قيد المعالجة لهذا الكيان. حاول لاحقًا.', 429);
        }

        try {
            $m = CurrencyCommission::query()
                ->with(['currencyRel:id,currencie_name','groupRel:id,display_name,group_name'])
                ->where('entity_id', $eid)
                ->find($id);

            if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

            return $this->ok($this->transformRow($m), 'تم الجلب');
        } finally {
            $this->releaseEntityFsLock($lock);
        }
    }

    public function store(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());

        $sig = sha1(json_encode(['r'=>'store','eid'=>$eid,'body'=>$r->all()], JSON_UNESCAPED_UNICODE));
        if ($this->isRapidRepeat($eid, $sig)) {
            return $this->fail('تم تجاهل التكرار السريع لنفس الطلب.', 429);
        }

        $lock = $this->acquireEntityFsLock($eid);
        if (!$lock) {
            return $this->fail('يوجد طلب آخر قيد المعالجة لهذا الكيان. حاول لاحقًا.', 429);
        }

        try {
            // تحقق خفيف جدًا (بدون required/exists/in)
            $in = $r->validate([
                'all_groups'        => ['sometimes','boolean'],
                'group_id'          => ['sometimes','integer'],
                'transfer_type'     => ['sometimes','integer'], // 0/1/2 — نأخذ كما هو
                'all_currencies'    => ['sometimes','boolean'],
                'currency_id'       => ['sometimes','integer'],
                'amount_min'        => ['sometimes','numeric'],
                'amount_max'        => ['sometimes','numeric'],
                'commission_amount' => ['sometimes','numeric'],
                'is_active'         => ['sometimes','boolean'],
            ]);

            $allGroups     = (bool) ($in['all_groups'] ?? false);
            $allCurrencies = (bool) ($in['all_currencies'] ?? false);

            $payload = [
                'entity_id'         => $eid,
                'all_groups'        => $allGroups,
                'group_id'          => $allGroups ? 0 : (int) ($in['group_id'] ?? 0),
                'transfer_type'     => (int) ($in['transfer_type'] ?? 0), // لا نغيّرها بسبب all_groups
                'all_currencies'    => $allCurrencies,
                'currency_id'       => $allCurrencies ? 0 : (int) ($in['currency_id'] ?? 0),
                'amount_min'        => $in['amount_min']        ?? 0,
                'amount_max'        => $in['amount_max']        ?? ($in['amount_min'] ?? 0),
                'commission_amount' => $in['commission_amount'] ?? 0,
                'is_active'         => (bool) ($in['is_active'] ?? true),
            ];

            if ($payload['amount_min'] !== null && $payload['amount_max'] !== null) {
                if ((float) $payload['amount_min'] > (float) $payload['amount_max']) {
                    [$payload['amount_min'], $payload['amount_max']] = [$payload['amount_max'], $payload['amount_min']];
                }
            }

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
        } finally {
            $this->releaseEntityFsLock($lock);
        }
    }

    public function update(Request $r, int $id)
    {
        $eid  = $this->entityIdForUser($r->user());

        $sig = sha1(json_encode(['r'=>'update','eid'=>$eid,'id'=>$id,'body'=>$r->all()], JSON_UNESCAPED_UNICODE));
        if ($this->isRapidRepeat($eid, $sig)) {
            return $this->fail('تم تجاهل التكرار السريع لنفس الطلب.', 429);
        }

        $lock = $this->acquireEntityFsLock($eid);
        if (!$lock) {
            return $this->fail('يوجد طلب آخر قيد المعالجة لهذا الكيان. حاول لاحقًا.', 429);
        }

        try {
            $m = CurrencyCommission::where('entity_id',$eid)->find($id);
            if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

            // تحقق خفيف جدًا
            $in = $r->validate([
                'all_groups'        => ['sometimes','boolean'],
                'group_id'          => ['sometimes','integer'],
                'transfer_type'     => ['sometimes','integer'], // 0/1/2
                'all_currencies'    => ['sometimes','boolean'],
                'currency_id'       => ['sometimes','integer'],
                'amount_min'        => ['sometimes','numeric'],
                'amount_max'        => ['sometimes','numeric'],
                'commission_amount' => ['sometimes','numeric'],
                'is_active'         => ['sometimes','boolean'],
            ]);

            $allGroups     = array_key_exists('all_groups',$in)     ? (bool)$in['all_groups']     : (bool)$m->all_groups;
            $allCurrencies = array_key_exists('all_currencies',$in) ? (bool)$in['all_currencies'] : (bool)$m->all_currencies;

            $payload = [
                'entity_id'         => $eid,
                'all_groups'        => $allGroups,
                'group_id'          => $allGroups ? 0 : (int)($in['group_id'] ?? $m->group_id),
                'transfer_type'     => (int)($in['transfer_type'] ?? $m->transfer_type), // كما يرسله العميل
                'all_currencies'    => $allCurrencies,
                'currency_id'       => $allCurrencies ? 0 : (int)($in['currency_id'] ?? $m->currency_id),
                'amount_min'        => array_key_exists('amount_min',$in)        ? $in['amount_min']        : $m->amount_min,
                'amount_max'        => array_key_exists('amount_max',$in)        ? $in['amount_max']        : $m->amount_max,
                'commission_amount' => array_key_exists('commission_amount',$in) ? $in['commission_amount'] : $m->commission_amount,
                'is_active'         => array_key_exists('is_active',$in)         ? (bool)$in['is_active']   : (bool)$m->is_active,
            ];

            if ($payload['amount_min'] !== null && $payload['amount_max'] !== null) {
                if ((float) $payload['amount_min'] > (float) $payload['amount_max']) {
                    [$payload['amount_min'], $payload['amount_max']] = [$payload['amount_max'], $payload['amount_min']];
                }
            }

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
        } finally {
            $this->releaseEntityFsLock($lock);
        }
    }

    public function destroy(Request $r, int $id)
    {
        $eid  = $this->entityIdForUser($r->user());

        $sig = sha1(json_encode(['r'=>'destroy','eid'=>$eid,'id'=>$id]));
        if ($this->isRapidRepeat($eid, $sig)) {
            return $this->fail('تم تجاهل التكرار السريع لنفس الطلب.', 429);
        }

        $lock = $this->acquireEntityFsLock($eid);
        if (!$lock) {
            return $this->fail('يوجد طلب آخر قيد المعالجة لهذا الكيان. حاول لاحقًا.', 429);
        }

        try {
            $m = CurrencyCommission::where('entity_id',$eid)->find($id);
            if (!$m) return $this->fail('لم يتم العثور على السجل', 404);

            $m->delete();
            return $this->ok(null, 'تم الحذف');
        } finally {
            $this->releaseEntityFsLock($lock);
        }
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
            || $driverCode === 1062
            || str_contains($msg, 'UNIQUE')
            || str_contains($msg, 'duplicate')
            || str_contains($msg, '2627') // SQL Server unique
            || str_contains($msg, '2601'); // SQL Server unique
    }
}
