<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\Whatsapp\WhatsGroupMember;
use App\Models\TblTargat;
use App\Models\TblAccount;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WhatsCrudController extends Controller
{
    /* ===================== Helpers عامة ===================== */

    /**
     * ✅ يجيب entity_id لصاحب التوكن بشكل صحيح:
     *   - من حقل entity_id في جدول users إن وجد
     *   - أو من العلاقة entity
     *   - أو من currentTeam
     *   - أو من current_team_id
     *   - وأخيراً من id
     */
    protected function entityIdForUser($user): int
    {
        if (! $user) {
            return 0;
        }

        $eid =
            ($user->entity_id ?? null)
            ?? (optional($user->entity)->id ?? null)
            ?? (optional($user->currentTeam)->id ?? null)
            ?? ($user->current_team_id ?? null)
            ?? $user->id;

        return (int) $eid;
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

    /**
     * Payload موحّد: current_page + data[]
     */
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

    /**
     * Payload مع map للسجلات
     */
    protected function pagePayloadMapped($rows, callable $map, int $fallbackPage = 1): array
    {
        if (method_exists($rows, 'currentPage')) {
            return [
                'current_page' => (int) $rows->currentPage(),
                'data'         => collect($rows->items())->map($map)->values(),
            ];
        }

        return [
            'current_page' => $fallbackPage,
            'data'         => collect($rows)->map($map)->values(),
        ];
    }

    /**
     * تمثيل سطر واحد من wa_groups بشكل مسطّح وواضح
     */
    protected function groupListItem(WhatsGroupLink $g): array
    {
        return [
            'id'             => $g->id,
            'group_jid'      => $g->group_jid,
            'group_name'     => $g->group_name,
            'display_name'   => $g->display_name,

            'account_id'     => $g->account_id,
            'account_name'   => $g->account_name,
            'account_msisdn' => $g->account_msisdn,

            'entity_name'    => $g->entity_name,

            'currency_id'    => $g->currency_id,
            'currency'       => $g->currency,
            'all_currencies' => $g->currency_id === null,

            'transfer_type'  => $g->transfer_type,

            'all_users'      => (bool) $g->all_users,
            'employee_id'    => $g->employee_id,
            'employee_name'  => optional($g->employee)->employee_name,

            'allow_in_group' => (bool) $g->allow_in_group,
            'active'         => (bool) $g->active,
            'created_at'     => $g->created_at ? $g->created_at->toISOString() : null,
        ];
    }

    /* ===================== Groups ===================== */

    /**
     * GET /api/wa/groups?q=&active=1&per_page=20&all=1
     * ➜ يعرض فقط مجموعات نفس كيان صاحب التوكن (entity_id)
     * ➜ لا يعرض مجموعات الشركات الثانية نهائياً
     */
    public function groupsIndex(Request $r)
    {
        $user = $r->user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $eid  = $this->entityIdForUser($user);
        $sort = $r->input('sort', 'id');
        $dir  = $r->input('dir', 'desc');
        $per  = (int) $r->input('per_page', 50);
        $all  = $r->boolean('all', false);

        // ✅ مهم: نفلتر على entity_id لصاحب التوكن فقط
        $q = WhatsGroupLink::where('entity_id', $eid)
            ->with(['employee:id,employee_name']);

        // 🔎 البحث النصي الاختياري
        if ($s = trim((string) $r->input('q', ''))) {
            $q->where(function ($x) use ($s) {
                $x->where('group_name', 'like', "%$s%")
                  ->orWhere('display_name', 'like', "%$s%")
                  ->orWhere('account_name', 'like', "%$s%")
                  ->orWhere('entity_name', 'like', "%$s%")
                  ->orWhere('group_jid', 'like', "%$s%");
            });
        }

        // 🔧 الفلاتر الاختيارية (لو أرسلتها من الواجهة)
        if ($r->filled('active'))         $q->where('active', (bool) $r->boolean('active'));
        if ($r->filled('allow_in_group')) $q->where('allow_in_group', (bool) $r->boolean('allow_in_group'));
        if ($r->filled('transfer_type'))  $q->where('transfer_type', (int) $r->input('transfer_type'));
        if ($r->filled('currency_id'))    $q->where('currency_id', (int) $r->input('currency_id'));
        if ($r->filled('session_name'))   $q->where('session_name', $r->input('session_name'));

        if ($r->filled('all_users'))      $q->where('all_users', (bool) $r->boolean('all_users'));
        if ($r->filled('employee_id'))    $q->where('employee_id', (int) $r->input('employee_id'));

        // ترتيب
        $q->orderBy($sort, $dir);

        // جلب
        $rows = $all ? $q->get() : $q->paginate($per);

        return $this->ok(
            $this->pagePayloadMapped(
                $rows,
                fn (WhatsGroupLink $g) => $this->groupListItem($g)
            ),
            'تم جلب المجموعات'
        );
    }

    /**
     * GET /api/wa/groups/{id}
     * يرجّع مجموعة واحدة لنفس كيان صاحب التوكن فقط
     */
    public function groupsShow(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $row = WhatsGroupLink::where('entity_id', $eid)
            ->with(['employee:id,employee_name'])
            ->find($id);

        if (! $row) {
            return $this->fail('لم يتم العثور على المجموعة', 404);
        }

        return $this->ok(
            $this->pagePayloadMapped(
                collect([$row]),
                fn (WhatsGroupLink $g) => $this->groupListItem($g)
            ),
            'تم جلب المجموعة'
        );
    }

    /**
     * POST /api/wa/groups
     */
    public function groupsStore(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'session_name'   => ['nullable','string','max:191'],
            'group_jid'      => ['required','string','max:191',
                Rule::unique('wa_groups','group_jid')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
            'group_name'     => ['nullable','string','max:191'],

            'account_id'     => ['sometimes','nullable','integer',
                Rule::exists('tbl_accounts','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],

            'account_msisdn' => ['nullable','string','max:32'],
            'transfer_type'  => ['nullable','integer','in:1,2'],

            'currency_id'    => ['sometimes','nullable','integer',
                Rule::exists('currencies','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
            'all_currencies' => ['sometimes','boolean'],

            'entity_name'    => ['nullable','string','max:191'],
            'allow_in_group' => ['boolean'],
            'active'         => ['boolean'],

            'all_users'      => ['sometimes','boolean'],
            'employee_id'    => ['sometimes','nullable','integer',
                Rule::exists('entity_employees','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
        ]);

        $data['entity_id']      = $eid;
        $data['allow_in_group'] = array_key_exists('allow_in_group', $data) ? (bool)$data['allow_in_group'] : false;
        $data['active']         = array_key_exists('active', $data) ? (bool)$data['active'] : true;

        // الحساب
        $accountId = (int)($data['account_id'] ?? 0);
        if ($accountId > 0) {
            $acc = TblAccount::where('entity_id', $eid)->where('id', $accountId)->first();
            if (! $acc) {
                throw ValidationException::withMessages([
                    'account_id' => 'الحساب غير موجود أو غير تابع لهذه الجهة.',
                ]);
            }
            $data['account_id']   = $acc->id;
            $data['account_name'] = $acc->account_name;
        } else {
            $data['account_id']   = null;
            $data['account_name'] = null;
        }

        // العملة + كافة العملات
        $allCurrencies = (bool)($data['all_currencies'] ?? false);
        unset($data['all_currencies']);

        if ($allCurrencies || !array_key_exists('currency_id', $data) || is_null($data['currency_id'])) {
            $data['currency_id'] = null;
            $data['currency']    = null;
        } else {
            $curId = (int)$data['currency_id'];
            $cur   = Currency::where('entity_id', $eid)->where('id', $curId)->first();
            if (! $cur) {
                throw ValidationException::withMessages([
                    'currency_id' => 'العملة غير موجودة أو غير تابعة لهذه الجهة.',
                ]);
            }
            $data['currency_id'] = $cur->id;
            $data['currency']    = $cur->currencie_name;
        }

        // المستخدمين
        $allUsers = (bool)($data['all_users'] ?? false);
        if ($allUsers) {
            $data['employee_id'] = null;
        } else {
            if (! array_key_exists('employee_id', $data) || is_null($data['employee_id'])) {
                throw ValidationException::withMessages([
                    'employee_id' => 'حقل الموظف مطلوب عند إيقاف خيار "كافة المستخدمين".',
                ]);
            }
        }

        // display_name
        $data['display_name'] = $data['group_name'] ?? $data['group_jid'];

        $row = WhatsGroupLink::create($data)->load(['employee:id,employee_name']);

        return $this->ok(
            $this->pagePayloadMapped(collect([$row]), fn (WhatsGroupLink $g) => $this->groupListItem($g)),
            'تم إنشاء المجموعة',
            201
        );
    }

    /**
     * PUT /api/wa/groups/{id}
     */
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

            'account_id'     => ['sometimes','nullable','integer',
                Rule::exists('tbl_accounts','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],

            'account_msisdn' => ['sometimes','nullable','string','max:32'],
            'transfer_type'  => ['sometimes','nullable','integer','in:1,2'],

            'currency_id'    => ['sometimes','nullable','integer',
                Rule::exists('currencies','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
            'all_currencies' => ['sometimes','boolean'],

            'entity_name'    => ['sometimes','nullable','string','max:191'],
            'allow_in_group' => ['sometimes','boolean'],
            'active'         => ['sometimes','boolean'],

            'all_users'      => ['sometimes','boolean'],
            'employee_id'    => ['sometimes','nullable','integer',
                Rule::exists('entity_employees','id')->where(fn($q)=>$q->where('entity_id',$eid))
            ],
        ]);

        // الحساب
        if (array_key_exists('account_id', $data)) {
            $accountId = (int)($data['account_id'] ?? 0);

            if ($accountId > 0) {
                $acc = TblAccount::where('entity_id', $eid)->where('id', $accountId)->first();
                if (! $acc) {
                    throw ValidationException::withMessages([
                        'account_id' => 'الحساب غير موجود أو غير تابع لهذه الجهة.',
                    ]);
                }
                $data['account_id']   = $acc->id;
                $data['account_name'] = $acc->account_name;
            } else {
                $data['account_id']   = null;
                $data['account_name'] = null;
            }
        }

        // العملة
        $allCurrencies = array_key_exists('all_currencies', $data)
            ? (bool)$data['all_currencies']
            : ($row->currency_id === null);

        unset($data['all_currencies']);


        if ($allCurrencies) {
            $data['currency_id'] = null;
            $data['currency']    = null;
        } elseif (array_key_exists('currency_id', $data)) {
            if (is_null($data['currency_id'])) {
                $data['currency'] = null;
            } else {
                $curId = (int)$data['currency_id'];
                $cur   = Currency::where('entity_id', $eid)->where('id', $curId)->first();
                if (! $cur) {
                    throw ValidationException::withMessages([
                        'currency_id' => 'العملة غير موجودة أو غير تابعة لهذه الجهة.',
                    ]);
                }
                $data['currency_id'] = $cur->id;
                $data['currency']    = $cur->currencie_name;
            }
        }

        // المستخدمين
        $allUsers = array_key_exists('all_users', $data)
            ? (bool)$data['all_users']
            : (bool)$row->all_users;

        if ($allUsers) {
            $data['employee_id'] = null;
        } else {
            $newEmployeeProvided = array_key_exists('employee_id', $data) && !is_null($data['employee_id']);
            $hasExistingEmployee = !is_null($row->employee_id);

            if (! $newEmployeeProvided && ! $hasExistingEmployee) {
                throw ValidationException::withMessages([
                    'employee_id' => 'حقل الموظف مطلوب عند إيقاف خيار "كافة المستخدمين".',
                ]);
            }
        }

        // display_name
        if (array_key_exists('group_name', $data)) {
            $data['display_name'] = $data['group_name'] ?? $row->display_name ?? $row->group_jid;
        }

        $row->fill($data)->save();
        $row->load(['employee:id,employee_name']);

        return $this->ok(
            $this->pagePayloadMapped(collect([$row]), fn (WhatsGroupLink $g) => $this->groupListItem($g)),
            'تم تحديث المجموعة'
        );
    }

    /* ===================== حذف مجموعة ===================== */

    public function groupsDestroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = WhatsGroupLink::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على المجموعة', 404);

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

        DB::transaction(function () use ($row) {
            WhatsGroupMember::where('entity_id', $row->entity_id)
                ->where('group_id', $row->id)
                ->delete();

            $row->delete();
        });

        return $this->ok($this->pagePayload(collect([])), 'تم حذف المجموعة');
    }

    /* ===================== Members ===================== */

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
