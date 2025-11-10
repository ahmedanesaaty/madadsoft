<?php

namespace App\Http\Controllers\Licensing;

use App\Http\Controllers\Controller;
use App\Models\ModuleRequest;
use App\Enums\SystemModule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ModuleRequestCrudController extends Controller
{
    /* يحدّد كيان المستخدم من التوكن */
    protected function entityIdForUser($user): int
    {
        return (int) ($user->current_team_id ?? $user->id);
    }

    /* ردود موحّدة */
    protected function ok($data = null, string $msg = 'ok', int $code = 200)
    {
        return response()->json(['success' => true, 'message' => $msg, 'data' => $data], $code);
    }

    protected function fail($msg, int $code = 400, $error = null)
    {
        return response()->json(['success' => false, 'error' => ['message' => $msg, 'detail' => $error]], $code);
    }

    /**
     * يقبل Enum أو string ويُرجع [value,label,desc]
     */
    protected function enumInfo($value): array
    {
        try {
            $e = $value instanceof SystemModule ? $value : SystemModule::from((string) $value);
            $label = method_exists($e, 'getLabel') ? $e->getLabel() : $e->value;
            $desc  = method_exists($e, 'getDescription') ? $e->getDescription() : null;
            return [$e->value, $label, $desc];
        } catch (\Throwable) {
            $raw = is_object($value) && property_exists($value, 'value') ? (string) $value->value : (string) $value;
            return [$raw, null, null];
        }
    }

    protected function transformRow(ModuleRequest $m): array
    {
        [$value, $label, $desc] = $this->enumInfo($m->module);

        return [
            'id'             => (int) $m->id,
            'entity_id'      => (int) $m->entity_id,
            'module'         => $value,       // دائمًا string
            'module_label'   => $label,
            'module_desc'    => $desc,
            'status'         => (string) $m->status, // pending | approved | denied
            'reason'         => $m->reason,
            'admin_notes'    => $m->admin_notes,
            'approved_by'    => $m->approved_by ? (int) $m->approved_by : null,
            'starts_at'      => optional($m->starts_at)->toDateTimeString(),
            'expires_at'     => optional($m->expires_at)->toDateTimeString(),
            'remaining_days' => $m->remaining_days,
            'created_at'     => optional($m->created_at)->toDateTimeString(),
            'updated_at'     => optional($m->updated_at)->toDateTimeString(),
        ];
    }

    /* =========================
       (أ) جلب الأنظمة المتاحة للاختيار
       =========================
       يستبعد الأنظمة التي عليها طلب "pending" أو مفعّلة "approved".
       يسمح بإعادة التقديم للحالات "denied".
    */
    // GET /api/module-requests/options
    public function options(Request $r)
    {
        try {
            $eid = $this->entityIdForUser($r->user());

            $taken = ModuleRequest::where('entity_id', $eid)
                ->whereIn('status', ['pending', 'approved'])
                ->pluck('module')
                ->all();

            $opts = collect(SystemModule::cases())
                ->map(fn($m) => [
                    'value'       => $m->value,
                    'label'       => method_exists($m, 'getLabel') ? $m->getLabel() : $m->value,
                    'description' => method_exists($m, 'getDescription') ? $m->getDescription() : null,
                ])
                ->reject(fn($o) => in_array($o['value'], $taken))
                ->values()
                ->all();

            return $this->ok($opts);
        } catch (\Throwable $e) {
            return $this->fail('فشل جلب الأنظمة المتاحة.', 500, $e->getMessage());
        }
    }

    /* =========================
       (ب) إنشاء/إعادة تقديم الطلب
       =========================
       بسبب الفهرس الفريد (entity_id, module):
       - إن كان موجودًا approved → نرجع أنه مفعّل
       - إن كان pending         → نرجع أنه قيد الانتظار
       - إن كان denied          → نعيده pending ونحدّث السبب
    */
    // POST /api/module-requests
    public function store(Request $r)
    {
        $eid   = $this->entityIdForUser($r->user());
        $valid = array_map(fn($c) => $c->value, SystemModule::cases());

        $data = $r->validate([
            'module' => ['required', 'string', Rule::in($valid)],
            'reason' => ['nullable','string','max:1000'],
        ], [
            'module.required' => 'اختر النظام المطلوب.',
        ]);

        try {
            $row = ModuleRequest::where('entity_id', $eid)
                ->where('module', $data['module'])
                ->first();

            if ($row) {
                if ($row->status === 'approved') {
                    return $this->ok($this->transformRow($row), 'النظام مُفعّل');
                }
                if ($row->status === 'pending') {
                    return $this->ok($this->transformRow($row), 'طلبك موجود وقيد الانتظار');
                }

                // denied → إعادة تقديم
                DB::transaction(function () use ($row, $data) {
                    $row->fill([
                        'status'      => 'pending',
                        'reason'      => $data['reason'] ?? null,
                        'admin_notes' => null,
                        'approved_by' => null,
                        'starts_at'   => null,
                        'expires_at'  => null,
                    ])->save();
                });

                $row->refresh();
                return $this->ok($this->transformRow($row), 'تم إرسال الطلب من جديد — بانتظار المراجعة');
            }

            // إنشاء جديد
            $m = DB::transaction(function () use ($eid, $data) {
                return ModuleRequest::create([
                    'entity_id' => $eid,
                    'module'    => $data['module'],
                    'status'    => 'pending',
                    'reason'    => $data['reason'] ?? null,
                ]);
            });

            return $this->ok($this->transformRow($m), 'تم الإضافة — يرجى انتظار موافقة الإدارة', 201);
        } catch (\Throwable $e) {
            return $this->fail('فشل إنشاء/تحديث الطلب.', 500, $e->getMessage());
        }
    }

    /* =========================
       (ج) التحقق من حالة نظام معيّن أو جلب كل الطلبات
       =========================
       - GET /api/module-requests?module=clinics  → حالة واحدة
       - GET /api/module-requests                 → كل طلبات الكيان
    */
    public function index(Request $r)
    {
        try {
            $eid = $this->entityIdForUser($r->user());

            if ($r->filled('module')) {
                $module = (string) $r->input('module');
                $row = ModuleRequest::where('entity_id', $eid)
                    ->where('module', $module)
                    ->first();

                if (!$row) {
                    return $this->ok(['state' => 'none', 'row' => null], 'لا يوجد طلب لهذا النظام');
                }

                return $this->ok([
                    'state' => $row->status, // pending | approved | denied
                    'row'   => $this->transformRow($row),
                ], 'حالة الطلب');
            }

            $rows = ModuleRequest::where('entity_id', $eid)
                ->orderByDesc('id')
                ->get();

            return $this->ok($rows->map(fn($m) => $this->transformRow($m))->values());
        } catch (\Throwable $e) {
            return $this->fail('فشل جلب الطلبات.', 500, $e->getMessage());
        }
    }
}
