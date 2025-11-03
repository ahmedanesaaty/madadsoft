<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\ExpressionAlias;
use App\Models\Currency;
use Illuminate\Http\Request;

class ExpressionAliasApiController extends Controller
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

    // GET /api/auth/wa/aliases?sort=id&dir=desc&per_page=50&all=1
    public function index(Request $r)
    {
        $eid  = $this->entityIdForUser($r->user());

        $allowedSort = ['id','original','alias','kind','created_at','updated_at'];
        $sort = $r->input('sort', 'id');
        $sort = in_array($sort, $allowedSort, true) ? $sort : 'id';
        $dir  = strtolower($r->input('dir','desc')) === 'asc' ? 'asc' : 'desc';
        $per  = (int) $r->input('per_page', 50);
        $all  = $r->boolean('all', false);

        $q = ExpressionAlias::where('entity_id', $eid)->orderBy($sort, $dir);

        $rows = $all ? $q->get() : $q->paginate($per);

        return $this->ok($this->pagePayload($rows));
    }

    // GET /api/auth/wa/aliases/{id}
    public function show(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = ExpressionAlias::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على السجل', 404);

        return $this->ok($this->pagePayload(collect([$row])));
    }

    // POST /api/auth/wa/aliases
    public function store(Request $r)
    {
        $eid = $this->entityIdForUser($r->user());

        $data = $r->validate(
            [
                'kind'        => ['required','string','max:255'],   // تُحفظ كما أُرسلت (عربي/إنجليزي)
                'original'    => ['required','string','max:255'],
                'alias'       => ['nullable','string','max:255'],    // بدون أي تعبئة افتراضية
                'currency_id' => ['nullable','integer','exists:currencies,id'],
            ],
            [
                'required' => 'حقل :attribute مطلوب.',
                'max'      => 'أقصى طول لحقل :attribute هو :max حرفًا.',
                'exists'   => 'المعرف غير موجود.',
            ],
            [
                'kind'        => 'النوع',
                'original'    => 'النص الأصلي',
                'alias'       => 'البديل',
                'currency_id' => 'العملة',
            ]
        );

        // إن كان النوع عملة (بالعربي) أو بالإنجليزي "currency" نطلب currency_id فقط — بدون أي قيم افتراضية
        $isCurrency = ($data['kind'] === 'عملة') || (strtolower($data['kind']) === 'currency');

        if ($isCurrency) {
            if (empty($data['currency_id'])) {
                return $this->fail('عند اختيار النوع "عملة" يجب إرسال currency_id.', 422);
            }
            // لا نملأ alias تلقائياً — تبقى كما أُرسلت (حتى لو null)
        } else {
            // لغير العملة لا نفرض alias، ونضمن عدم ربط currency_id
            $data['currency_id'] = null;
        }

        try {
            $row = ExpressionAlias::create([
                'entity_id'   => $eid,
                'kind'        => $data['kind'],        // تُحفظ كما أرسلها المستخدم
                'original'    => $data['original'],
                'alias'       => $data['alias'] ?? null, // لا تعبئة افتراضية
                'currency_id' => $data['currency_id'] ?? null,
            ]);

            return $this->ok($this->pagePayload(collect([$row])), 'تم إنشاء السجل بنجاح.', 201);
        } catch (\Throwable $e) {
            return $this->fail('تعذّر إنشاء السجل. يرجى مراجعة القيم المُرسلة.', 422, $e->getMessage());
        }
    }

    // PUT/PATCH /api/auth/wa/aliases/{id}
    public function update(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = ExpressionAlias::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على السجل', 404);

        $data = $r->validate([
            'kind'        => ['sometimes','required','string','max:255'], // تُحفظ كما أُرسلت
            'original'    => ['sometimes','required','string','max:255'],
            'alias'       => ['sometimes','nullable','string','max:255'], // بدون تعبئة افتراضية
            'currency_id' => ['sometimes','nullable','integer','exists:currencies,id'],
        ], [], [
            'kind'        => 'النوع',
            'original'    => 'النص الأصلي',
            'alias'       => 'البديل',
            'currency_id' => 'العملة',
        ]);

        // حدد النوع النهائي كما سيرسله المستخدم أو كما هو مخزون
        $finalKind = array_key_exists('kind', $data) ? (string)$data['kind'] : (string)$row->kind;
        $isCurrency = ($finalKind === 'عملة') || (strtolower($finalKind) === 'currency');

        if ($isCurrency) {
            // لو النوع عملة: يجب وجود currency_id (إما جديد في الطلب أو المخزون سابقاً)
            $finalCurrencyId = $data['currency_id'] ?? $row->currency_id;
            if (empty($finalCurrencyId)) {
                return $this->fail('عند اختيار النوع "عملة" يجب إرسال currency_id.', 422);
            }
            // لا نغيّر alias — يبقى كما أرسله المستخدم إن وُجد، أو كما هو
            $data['currency_id'] = $finalCurrencyId;
        } else {
            // لغير العملة لا نفرض alias، ونضمن حذف أي ربط عملة
            $data['currency_id'] = null;
        }

        $row->fill($data)->save();

        return $this->ok($this->pagePayload(collect([$row])), 'تم تحديث السجل');
    }

    // DELETE /api/auth/wa/aliases/{id}
    public function destroy(Request $r, int $id)
    {
        $eid = $this->entityIdForUser($r->user());
        $row = ExpressionAlias::where('entity_id', $eid)->find($id);
        if (! $row) return $this->fail('لم يتم العثور على السجل', 404);

        $row->delete();

        return $this->ok($this->pagePayload(collect([])), 'تم حذف السجل');
    }
}
