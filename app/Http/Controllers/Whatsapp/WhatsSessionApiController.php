<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\Whatsapp\WhatsSession; // ✅ مهم: المسار الصحيح
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WhatsSessionApiController extends Controller
{
    /* ===== Helpers ===== */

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

    /* ===== Endpoints: إضافة + حذف فقط ===== */

    /**
     * POST /api/auth/wa/sessions
     * body: { person_name, session_name, is_connected? }
     * session_name فريد على مستوى الجدول.
     */
    public function store(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate([
            'person_name'  => ['required','string','max:191'],
            'session_name' => ['required','string','max:191', Rule::unique('whats_sessions','session_name')],
            'is_connected' => ['sometimes','boolean'],
        ], [
            'person_name.required'  => 'اسم الشخص مطلوب.',
            'session_name.required' => 'اسم الجلسة مطلوب.',
            'session_name.unique'   => 'اسم الجلسة مستخدم مسبقًا.',
        ]);

        try {
            $row = WhatsSession::create([
                'entity_id'    => $eid,
                'person_name'  => trim((string) $data['person_name']),
                'session_name' => trim((string) $data['session_name']),
                'is_connected' => (bool) ($data['is_connected'] ?? false),
            ]);

            // نرجّع السجل كاملاً (بسيط وواضح)
            return $this->ok($row, 'تم إنشاء الجلسة بنجاح.', 201);
        } catch (\Throwable $e) {
            return $this->fail('تعذّر إنشاء الجلسة.', 422, $e->getMessage());
        }
    }

    /**
     * DELETE /api/auth/wa/sessions/{id}
     */
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());

        $row = WhatsSession::find($id);
        if (! $row) {
            return $this->fail('السجل غير موجود.', 404);
        }
        if ((int) $row->entity_id !== $eid) {
            // توضيح السبب بدل 404
            return $this->fail('السجل لا يخص جهتك الحالية.', 403);
        }

        try {
            $row->delete();
            // بدون pagePayload لتجنب خطأ method_exists مع المصفوفات
            return $this->ok(null, 'تم حذف الجلسة');
        } catch (\Throwable $e) {
            $code = str_contains($e->getMessage(), 'Integrity constraint violation') ? 409 : 500;
            $msg  = $code === 409 ? 'لا يمكن حذف الجلسة بسبب قيود مرجعية.' : 'تعذّر حذف الجلسة.';
            return $this->fail($msg, $code, $e->getMessage());
        }
    }
}
