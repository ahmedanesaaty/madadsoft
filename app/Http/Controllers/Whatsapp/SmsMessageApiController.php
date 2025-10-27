<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\SmsMessage;
use Illuminate\Http\Request;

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

    /* ===== CRUD ===== */

    // GET /api/auth/wa/sms?sort=id&dir=desc&per_page=50&all=1
    public function index(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $allowedSort = ['id','sender_number','active','created_at','updated_at'];
        $sort = $r->input('sort', 'id');
        $sort = in_array($sort, $allowedSort, true) ? $sort : 'id';
        $dir  = strtolower($r->input('dir','desc')) === 'asc' ? 'asc' : 'desc';
        $per  = (int) $r->input('per_page', 50);
        $all  = $r->boolean('all', false);

        $q = SmsMessage::where('entity_id', $eid)->orderBy($sort, $dir);

        $rows = $all ? $q->get() : $q->paginate($per);

        return $this->ok($this->pagePayload($rows));
    }

    // GET /api/auth/wa/sms/{id}
    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = SmsMessage::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على السجل', 404);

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
            return $this->ok($this->pagePayload(collect([$row])), 'تم إنشاء السجل بنجاح.', 201);
        } catch (\Throwable $e) {
            return $this->fail('تعذّر إنشاء السجل. يرجى مراجعة القيم المُرسلة.', 422, $e->getMessage());
        }
    }

    // PUT/PATCH /api/auth/wa/sms/{id}
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = SmsMessage::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على السجل', 404);

        $data = $r->validate(
            [
                'sender_number'    => ['sometimes','required','string','max:32'],
                'original_message' => ['sometimes','required','string'],
                'active'           => ['sometimes','boolean'],
            ],
            [],
            [
                'sender_number'    => 'رقم الحساب',
                'original_message' => 'الرسالة الأصلية',
                'active'           => 'الحالة',
            ]
        );

        // نحافظ على السكوب بالكيان — حتى لو أرسل entity_id بالخطأ لن يُحدّث
        $row->fill($data)->save();

        return $this->ok($this->pagePayload(collect([$row])), 'تم تحديث السجل');
    }

    // DELETE /api/auth/wa/sms/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = SmsMessage::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على السجل', 404);

        $row->delete();

        return $this->ok($this->pagePayload(collect([])), 'تم حذف السجل');
    }
}
