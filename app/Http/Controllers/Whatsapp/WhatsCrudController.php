<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\Whatsapp\WhatsGroupMember;
use App\Models\TblTargat;                 // ✅ فحص الارتباط قبل الحذف
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;     // ✅ للتأكد من وجود الجدول بأمان
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WhatsCrudController extends Controller
{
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
        // توحيد الإخراج: current_page + data[]
        if (method_exists($rows, 'currentPage')) {
            return [
                'current_page' => (int) $rows->currentPage(),
                'data'         => collect($rows->items())->values(),
            ];
        }
        // في حالة get() / all=1
        return [
            'current_page' => $fallbackPage,
            'data'         => collect($rows)->values(),
        ];
    }

    /* ===== Groups ===== */

    public function groupsIndex(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());
        $sort = $r->input('sort', 'id');
        $dir  = $r->input('dir', 'desc');
        $per  = (int) $r->input('per_page', 50);
        $all  = $r->boolean('all', false);

        $q = WhatsGroupLink::where('entity_id', $eid)
            ->with(['employee:id,employee_name']); // 👈 نُرجع اسم الموظف

        if ($s = trim((string) $r->input('q', ''))) {
            $q->where(function ($x) use ($s) {
                $x->where('group_name', 'like', "%$s%")
                  ->orWhere('display_name', 'like', "%$s%")
                  ->orWhere('account_name', 'like', "%$s%")
                  ->orWhere('entity_name', 'like', "%$s%")
                  ->orWhere('group_jid', 'like', "%$s%");
            });
        }

        if ($r->filled('active'))         $q->where('active', (bool) $r->boolean('active'));
        if ($r->filled('allow_in_group')) $q->where('allow_in_group', (bool) $r->boolean('allow_in_group'));
        if ($r->filled('transfer_type'))  $q->where('transfer_type', (int) $r->input('transfer_type'));
        if ($r->filled('currency'))       $q->where('currency', $r->input('currency'));
        if ($r->filled('currency_id'))    $q->where('currency_id', (int) $r->input('currency_id'));
        if ($r->filled('session_name'))   $q->where('session_name', $r->input('session_name'));

        // 👇 فلاتر الموظفين
        if ($r->filled('all_users'))      $q->where('all_users', (bool) $r->boolean('all_users'));
        if ($r->filled('employee_id'))    $q->where('employee_id', (int) $r->input('employee_id'));
        if ($r->filled('employee_name')) {
            $name = trim((string) $r->input('employee_name'));
            $q->whereHas('employee', function ($w) use ($name) {
                $w->where('employee_name', 'like', "%{$name}%");
            });
        }

        $q->orderBy($sort, $dir);

        $rows = $all ? $q->get() : $q->paginate($per);

        return $this->ok($this->pagePayload($rows));
    }

    public function groupsShow(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupLink::where('entity_id', $eid)
            ->with(['employee:id,employee_name'])  // 👈
            ->find($id);

        if (! $row) return $this->fail('لم يتم العثور على المجموعة', 404);

        // توحيد الإخراج حتى في show
        return $this->ok($this->pagePayload(collect([$row])));
    }

    public function groupsStore(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'session_name'   => ['nullable','string','max:191'],
            'group_jid'      => ['required','string','max:191',
                Rule::unique('wa_groups','group_jid')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
            'group_name'     => ['nullable','string','max:191'],
            'display_name'   => ['nullable','string','max:191'],
            'account_name'   => ['nullable','string','max:191'],
            'country_dial'   => ['nullable','string','max:8'],
            'account_msisdn' => ['nullable','string','max:32'],
            'transfer_type'  => ['nullable','integer','in:1,2'],

            // العملة
            'currency_id'    => ['sometimes','nullable','integer',
                Rule::exists('currencies','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
            'currency'       => ['sometimes','nullable','string','max:12'],

            'entity_name'    => ['nullable','string','max:191'],
            'allow_in_group' => ['boolean'],
            'active'         => ['boolean'],

            // 👇 حقول الموظفين
            'all_users'      => ['sometimes','boolean'],
            'employee_id'    => ['sometimes','nullable','integer',
                Rule::exists('entity_employees','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
        ]);

        $data['entity_id']      = $eid;
        $data['allow_in_group'] = array_key_exists('allow_in_group', $data) ? (bool)$data['allow_in_group'] : false;
        $data['active']         = array_key_exists('active', $data) ? (bool)$data['active'] : true;

        // فضّ التعارض بين currency_id و currency
        if (array_key_exists('currency_id', $data) && !is_null($data['currency_id'])) {
            $data['currency'] = null;
        } elseif (array_key_exists('currency', $data) && !is_null($data['currency'])) {
            $data['currency_id'] = null;
        }

        // 👇 منطق الموظفين
        $allUsers = (bool)($data['all_users'] ?? false);
        if ($allUsers) {
            $data['employee_id'] = null; // تجاهل الموظف
        } else {
            if (! array_key_exists('employee_id', $data) || is_null($data['employee_id'])) {
                throw ValidationException::withMessages([
                    'employee_id' => 'حقل الموظف مطلوب عند إيقاف خيار "كافة المستخدمين".',
                ]);
            }
        }

        $row = WhatsGroupLink::create($data)->load(['employee:id,employee_name']);

        return $this->ok($this->pagePayload(collect([$row])), 'تم إنشاء المجموعة', 201);
    }

    public function groupsUpdate(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupLink::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على المجموعة', 404);

        $data = $r->validate([
            'session_name'   => ['sometimes','nullable','string','max:191'],
            'group_jid'      => ['sometimes','required','string','max:191',
                Rule::unique('wa_groups','group_jid')
                    ->where(fn($q)=>$q->where('entity_id',$eid))
                    ->ignore($row->id)
            ],
            'group_name'     => ['sometimes','nullable','string','max:191'],
            'display_name'   => ['sometimes','nullable','string','max:191'],
            'account_name'   => ['sometimes','nullable','string','max:191'],
            'country_dial'   => ['sometimes','nullable','string','max:8'],
            'account_msisdn' => ['sometimes','nullable','string','max:32'],
            'transfer_type'  => ['sometimes','nullable','integer','in:1,2'],

            'currency_id'    => ['sometimes','nullable','integer',
                Rule::exists('currencies','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
            'currency'       => ['sometimes','nullable','string','max:12'],

            'entity_name'    => ['sometimes','nullable','string','max:191'],
            'allow_in_group' => ['sometimes','boolean'],
            'active'         => ['sometimes','boolean'],

            // 👇 حقول الموظفين
            'all_users'      => ['sometimes','boolean'],
            'employee_id'    => ['sometimes','nullable','integer',
                Rule::exists('entity_employees','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
        ]);

        // فضّ التعارض للعملة
        if (array_key_exists('currency_id', $data) && !is_null($data['currency_id'])) {
            $data['currency'] = null;
        } elseif (array_key_exists('currency', $data) && !is_null($data['currency'])) {
            $data['currency_id'] = null;
        }

        // 👇 منطق الموظفين عند التحديث
        $allUsers = array_key_exists('all_users', $data) ? (bool)$data['all_users'] : (bool)$row->all_users;

        if ($allUsers) {
            $data['employee_id'] = null; // تجاهل الموظف عند كافة المستخدمين
        } else {
            // إذا تحوّلنا إلى وضع "مستخدم محدد" ولا يوجد employee_id جديد ولا قديم => خطأ
            $newEmployeeProvided = array_key_exists('employee_id', $data) && !is_null($data['employee_id']);
            $hasExistingEmployee = !is_null($row->employee_id);

            if (! $newEmployeeProvided && ! $hasExistingEmployee) {
                throw ValidationException::withMessages([
                    'employee_id' => 'حقل الموظف مطلوب عند إيقاف خيار "كافة المستخدمين".',
                ]);
            }
        }

        $row->fill($data)->save();

        $row->load(['employee:id,employee_name']);

        return $this->ok($this->pagePayload(collect([$row])), 'تم تحديث المجموعة');
    }

    public function groupsDestroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupLink::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على المجموعة', 404);

        // ✅ فحص الارتباط: لو المجموعة مستخدمة في tbltargat نرجّع رسالة فقط ولا نحذف
        try {
            if (Schema::hasTable((new TblTargat)->getTable())) {
                $blocked = (int) TblTargat::where('wa_group_id', $row->id)->count();
                if ($blocked > 0) {
                    return $this->fail(
                        'لا يمكن حذف المجموعة لأنها مرتبطة ببيانات الجهات. يرجى حذف بيانات المجموعات من إدارة الجهات أولًا.',
                        409,
                        ['refs' => $blocked]
                    );
                }
            }
        } catch (\Throwable $e) {
            return $this->fail('تعذر التحقق من الارتباطات، يرجى المحاولة لاحقًا.', 500, $e->getMessage());
        }

        // ✅ غير مرتبطة ➜ نحذف الأعضاء ثم المجموعة داخل Transaction
        DB::transaction(function () use ($row) {
            WhatsGroupMember::where('entity_id', $row->entity_id)
                ->where('group_id', $row->id)
                ->delete();

            $row->delete();
        });

        return $this->ok($this->pagePayload(collect([])), 'تم حذف المجموعة');
    }

    /* ===== Members ===== */

    // GET /api/wa/groups/{group}/members?q=&active=1&sort=member_name&dir=asc&per_page=50&all=1
    public function membersIndex(Request $r, int $group)
    {
        $eid = $this->entityIdForUser($r->user());
        $grp = WhatsGroupLink::where('entity_id', $eid)->find($group);
        if (! $grp) return $this->fail('لم يتم العثور على المجموعة', 404);

        $sort = $r->input('sort', 'member_name');
        $dir  = $r->input('dir', 'asc');
        $per  = (int) $r->input('per_page', 50);
        $all  = $r->boolean('all', false);

        $q = WhatsGroupMember::where('entity_id', $eid)
            ->where('group_id', $grp->id);

        if ($s = trim((string) $r->input('q', ''))) {
            $q->where(function ($x) use ($s) {
                $x->where('member_name', 'like', "%$s%")
                  ->orWhere('member_jid', 'like', "%$s%")
                  ->orWhere('member_id_clean', 'like', "%$s%")
                  ->orWhere('notes', 'like', "%$s%");
            });
        }

        if ($r->filled('active')) $q->where('active', (bool) $r->boolean('active'));

        $q->orderBy($sort, $dir);

        $rows = $all ? $q->get() : $q->paginate($per);

        return $this->ok($this->pagePayload($rows));
    }

    public function membersStore(Request $r, int $group)
    {
        $eid = $this->entityIdForUser($r->user());
        $grp = WhatsGroupLink::where('entity_id', $eid)->find($group);
        if (! $grp) return $this->fail('لم يتم العثور على المجموعة', 404);

        $data = $r->validate([
            'member_jid'      => ['required','string','max:191'],
            'member_id_clean' => ['nullable','string','max:32'],
            'member_name'     => ['nullable','string','max:191'],
            'active'          => ['boolean'],
            'notes'           => ['nullable','string','max:500'],
        ]);

        $exists = WhatsGroupMember::where('entity_id',$eid)
            ->where('group_id',$grp->id)
            ->where('member_jid',$data['member_jid'])
            ->exists();
        if ($exists) return $this->fail('العضو موجود مسبقًا في هذه المجموعة', 422);

        $data['entity_id'] = $eid;
        $data['group_id']  = $grp->id;
        $data['active']    = array_key_exists('active', $data) ? (bool)$data['active'] : true;

        $row = WhatsGroupMember::create($data);

        return $this->ok($this->pagePayload(collect([$row])), 'تم إضافة العضو', 201);
    }

    public function membersShow(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupMember::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على العضو', 404);

        return $this->ok($this->pagePayload(collect([$row])));
    }

    public function membersUpdate(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupMember::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على العضو', 404);

        $data = $r->validate([
            'member_jid'      => ['sometimes','required','string','max:191'],
            'member_id_clean' => ['sometimes','nullable','string','max:32'],
            'member_name'     => ['sometimes','nullable','string','max:191'],
            'active'          => ['sometimes','boolean'],
            'notes'           => ['sometimes','nullable','string','max:500'],
        ]);

        if (isset($data['member_jid'])) {
            $dup = WhatsGroupMember::where('entity_id',$eid)
                ->where('group_id',$row->group_id)
                ->where('member_jid',$data['member_jid'])
                ->where('id','!=',$row->id)
                ->exists();
            if ($dup) return $this->fail('العضو موجود مسبقًا في هذه المجموعة', 422);
        }

        $row->fill($data)->save();

        return $this->ok($this->pagePayload(collect([$row])), 'تم تحديث بيانات العضو');
    }

    public function membersDestroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupMember::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على العضو', 404);

        $row->delete();

        return $this->ok($this->pagePayload(collect([])), 'تم حذف العضو');
    }
}
