<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\SmsMessage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SmsMessageApiController extends Controller
{
    /* ===== Helpers ===== */

    protected function entityIdForUser($user): int
    {
        // نفس منطقك في باقي الـ APIs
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

    /* ===== Listing / CRUD ===== */

    /**
     * GET /api/auth/wa/sms
     *
     * الباراميترات:
     * - active_only=true|false  (الافتراضي true → يجلب المفعّل فقط)
     * - date=10/11/2025 أو 2025-11-10 (فلترة بتاريخ اليوم)
     * - limit=1 (لو وُجد يتجاهل الـ pagination ويعيد العدد المحدد فقط)
     * - sort=id|sender_number|active|created_at|updated_at
     * - dir=asc|desc
     * - per_page, all
     */
    public function index(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $allowedSort = ['id','sender_number','active','created_at','updated_at'];
        $sort = $r->input('sort', 'id');
        $sort = in_array($sort, $allowedSort, true) ? $sort : 'id';
        $dir  = strtolower($r->input('dir','desc')) === 'asc' ? 'asc' : 'desc';

        $per = (int) $r->input('per_page', 50);
        $per = $per > 0 ? $per : 50;

        // افتراضيًا يجلب فقط المفعّل
        $onlyActive = $r->boolean('active_only', true);
        $limit      = (int) $r->input('limit', 0);
        $dateInput  = $r->input('date');

        $q = SmsMessage::where('entity_id', $eid);

        // 1) فلترة بالحالة (مفعّل فقط)
        if ($onlyActive) {
            $q->where('active', true);
        }

        // 2) فلترة بتاريخ معيّن (created_at)
        if ($dateInput) {
            try {
                if (strpos($dateInput, '/') !== false) {
                    // شكل 10/11/2025
                    $dt = Carbon::createFromFormat('d/m/Y', $dateInput);
                } else {
                    // مثل 2025-11-10 أو أي صيغة تقبلها Carbon
                    $dt = Carbon::parse($dateInput);
                }

                $q->whereDate('created_at', $dt->toDateString());
            } catch (\Throwable $e) {
                return $this->fail(
                    'صيغة التاريخ غير صحيحة. استخدم 10/11/2025 أو 2025-11-10.',
                    422,
                    $e->getMessage()
                );
            }
        }

        $q->orderBy($sort, $dir);

        // 3) limit: يجلب عدد بسيط بدون pagination
        if ($limit > 0) {
            $rows = $q->limit($limit)->get();

            // لو ما في ولا سجل (مثلاً لا يوجد أي مفعّل) → رجّع 404
            if ($rows->isEmpty()) {
                return $this->fail(
                    'لا يوجد أي سجل مطابق للمعايير المطلوبة (لا يوجد SMS مفعّل).',
                    404
                );
            }

            return $this->ok($this->pagePayload($rows, 1));
        }

        // 4) الوضع العادي (مع / بدون pagination)
        $all  = $r->boolean('all', false);
        $rows = $all ? $q->get() : $q->paginate($per);

        return $this->ok($this->pagePayload($rows));
    }

    // GET /api/auth/wa/sms/{id}
    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = SmsMessage::where('entity_id', $eid)->find($id);
        if (! $row) {
            return $this->fail('لم يتم العثور على السجل', 404);
        }

        return $this->ok($this->pagePayload(collect([$row])));
    }

    // POST /api/auth/wa/sms
    public function store(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate(
            [
                'sender_number'    => ['required','string','max:32'],
                'original_message' => ['required','string'],
                'active'           => ['sometimes','boolean'], // 1 مفعل / 0 غير مفعل
            ],
            [
                'required' => 'حقل :attribute مطلوب.',
                'max'      => 'أقصى طول لحقل :attribute هو :max حرفًا.',
                'boolean'  => 'حقل :attribute يجب أن يكون 1 أو 0.',
            ],
            [
                'sender_number'    => 'رقم الحساب',
                'original_message' => 'الرسالة الأصلية',
                'active'           => 'الحالة',
            ]
        );

        $payload = [
            'entity_id'        => $eid,
            'sender_number'    => $data['sender_number'],
            'original_message' => $data['original_message'],
        ];

        if (array_key_exists('active', $data)) {
            $payload['active'] = (bool) $data['active'];
        }

        try {
            $row = SmsMessage::create($payload);

            return $this->ok(
                $this->pagePayload(collect([$row])),
                'تم إنشاء السجل بنجاح.',
                201
            );
        } catch (\Throwable $e) {
            return $this->fail(
                'تعذّر إنشاء السجل. يرجى مراجعة القيم المُرسلة.',
                422,
                $e->getMessage()
            );
        }
    }

    /**
     * PUT/PATCH /api/auth/wa/sms/{id}
     *
     * هذا الـ API الآن مخصص لتعديل "الحالة" فقط (مفعل / غير مفعل).
     * الجسم (JSON):
     *   { "active": 0 }  أو  { "active": 1 }
     */
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $row = SmsMessage::where('entity_id', $eid)->find($id);

        if (! $row) {
            // لا يوجد سجل بهذا الـ id لنفس الكيان → 404 صريحة
            return $this->fail('لم يتم العثور على السجل', 404);
        }

        // فقط نسمح بتعديل الحقل active
        $data = $r->validate(
            [
                'active' => ['required','boolean'],
            ],
            [
                'active.required' => 'حقل الحالة مطلوب.',
                'active.boolean'  => 'حقل الحالة يجب أن يكون 1 أو 0.',
            ],
            [
                'active' => 'الحالة',
            ]
        );

        $row->active = (bool) $data['active'];
        $row->save();

        $msg = $row->active
            ? 'تم تفعيل السجل.'
            : 'تم إلغاء تفعيل السجل.';

        // نرجّع نفس البناء الموحد مع سجل واحد
        return $this->ok(
            $this->pagePayload(collect([$row]), 1),
            $msg
        );
    }

    // DELETE /api/auth/wa/sms/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = SmsMessage::where('entity_id', $eid)->find($id);

        if (! $row) {
            return $this->fail('لم يتم العثور على السجل', 404);
        }

        $row->delete();

        return $this->ok(
            $this->pagePayload(collect([])),
            'تم حذف السجل'
        );
    }
}
