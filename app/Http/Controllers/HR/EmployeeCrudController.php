<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\EntityEmployee;
use App\Models\Whatsapp\WhatsGroupLink; // لمنع حذف موظف مرتبط بمجموعة
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;

class EmployeeCrudController extends Controller
{
    /* نفس أسلوبك السابق: نحدد entity_id من المستخدم */
    protected function entityIdForUser($user): int
    {
        return (int) ($user->current_team_id ?? $user->id);
    }

    /* توحيد الإخراج */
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

    /* =========================
             Employees
       ========================= */

    // GET /api/hr/employees  ➜ يعيد جميع الموظفين لهذا التوكن (بدون أي فلاتر)
    public function index(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());
        $rows = EntityEmployee::where('entity_id', $eid)->get();

        // نفس شكل الإخراج الموحد لديك
        return $this->ok($this->pagePayload($rows, 1));
    }

    // GET /api/hr/employees/{id}
    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = EntityEmployee::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على الموظف', 404);

        return $this->ok($this->pagePayload(collect([$row])));
    }

    // POST /api/hr/employees
    public function store(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'employee_name' => [
                'required','string','max:150',
                Rule::unique('entity_employees','employee_name')
                    ->where(fn($q)=>$q->where('entity_id',$eid)),
            ],
            'active' => ['sometimes','boolean'],
        ], [
            'employee_name.required' => 'اسم الموظف مطلوب.',
            'employee_name.unique'   => 'اسم الموظف موجود مسبقًا ضمن نفس الجهة.',
        ]);

        $data['entity_id'] = $eid;
        $data['active']    = array_key_exists('active', $data) ? (bool)$data['active'] : true;

        $row = EntityEmployee::create($data);

        return $this->ok($this->pagePayload(collect([$row])), 'تم إنشاء الموظف', 201);
    }

    // PUT/PATCH /api/hr/employees/{id}
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = EntityEmployee::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على الموظف', 404);

        $data = $r->validate([
            'employee_name' => [
                'sometimes','required','string','max:150',
                Rule::unique('entity_employees','employee_name')
                    ->where(fn($q)=>$q->where('entity_id',$eid))
                    ->ignore($row->id),
            ],
            'active' => ['sometimes','boolean'],
        ], [
            'employee_name.required' => 'اسم الموظف مطلوب.',
            'employee_name.unique'   => 'اسم الموظف موجود مسبقًا ضمن نفس الجهة.',
        ]);

        $row->fill($data)->save();

        return $this->ok($this->pagePayload(collect([$row])), 'تم تحديث الموظف');
    }

    // DELETE /api/hr/employees/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = EntityEmployee::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على الموظف', 404);

        // منع حذف موظف مرتبط بمجموعة WhatsApp (wa_groups.employee_id)
        if (Schema::hasTable((new WhatsGroupLink)->getTable())) {
            $inUse = WhatsGroupLink::where('entity_id', $eid)
                ->where('employee_id', $row->id)
                ->exists();
            if ($inUse) {
                return $this->fail(
                    'لا يمكن حذف الموظف لأنه مستخدم في ربط مجموعات الواتساب. أزل الربط أولًا ثم أعد المحاولة.',
                    409
                );
            }
        }

        $row->delete();

        return $this->ok($this->pagePayload(collect([])), 'تم حذف الموظف');
    }
}
