<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TblCurrencySms;
use App\Models\TblAccount; // 👈 بدل SmsAccount
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TblCurrencySmsController extends Controller
{
    /**
     * 👈 استخراج entity_id من التوكن
     */
    protected function resolveEntityId(Request $request): ?int
    {
        // 1) لو عندك guard اسمه accounts
        $user = $request->user('accounts');

        // 2) لو ما في → نستخدم الـ guard الافتراضي (sanctum..)
        if (! $user) {
            $user = $request->user();
        }

        // 3) احتياط: Auth::user()
        if (! $user) {
            $user = Auth::user();
        }

        if (! $user) {
            return null;
        }

        $entityId =
            ($user->entity_id            ?? null)
            ?? (optional($user->entity)->id       ?? null)
            ?? (optional($user->currentTeam)->id  ?? null)
            ?? ($user->current_team_id   ?? null);

        // 4) احتياط أخير: لو الكلاينت أرسل entity_id صراحة
        if (! $entityId) {
            $fromRequest = (int) $request->input('entity_id', 0);
            if ($fromRequest > 0) {
                $entityId = $fromRequest;
            }
        }

        return $entityId ? (int) $entityId : null;
    }

    /* ===================== أدوات مساعدة ===================== */

    protected function formatAmount($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $str = (string) $value;
        if (str_contains($str, '.')) {
            $str = rtrim(rtrim($str, '0'), '.');
        }

        return $str;
    }

    protected function mapRule(TblCurrencySms $rule): array
    {
        $allCurrencies = (bool) $rule->all_currencies || (int) $rule->currency_id === 0;
        $allAccounts   = (bool) $rule->all_accounts   || (int) $rule->sms_account_id === 0 || $rule->sms_account_id === null;

        $currencyName = $allCurrencies
            ? '— كافة العملات —'
            : ($rule->currencyRel?->currencie_name ?? '—');

        $accountName = $allAccounts
            ? '— كافة الحسابات —'
            : ($rule->smsAccount?->account_name ?? '—');

        return [
            'id'                      => $rule->id,
            'entity_id'               => (int) $rule->entity_id,

            'transfer_type'           => (int) $rule->transfer_type,
            'transfer_type_label'     => $rule->transfer_type_label,

            'all_accounts'            => (bool) $rule->all_accounts,
            'sms_account_id'          => $rule->sms_account_id,
            'sms_account_name'        => $accountName,

            'all_currencies'          => (bool) $rule->all_currencies,
            'currency_id'             => $rule->currency_id,
            'currency_name'           => $currencyName,

            'amount_min'              => $rule->amount_min !== null ? (float) $rule->amount_min : null,
            'amount_max'              => $rule->amount_max !== null ? (float) $rule->amount_max : null,
            'amount_min_label'        => $this->formatAmount($rule->amount_min),
            'amount_max_label'        => $this->formatAmount($rule->amount_max),
            'amount_range_label'      => $rule->amount_range_label,

            'commission_amount'       => $rule->commission_amount !== null ? (float) $rule->commission_amount : null,
            'commission_amount_label' => $this->formatAmount($rule->commission_amount),

            'is_active'               => (bool) $rule->is_active,
            'created_at'              => optional($rule->created_at)->toDateTimeString(),
            'updated_at'              => optional($rule->updated_at)->toDateTimeString(),
        ];
    }

    /* ===================== جلب القواعد ===================== */
    /**
     * GET /api/phon/sms-rules
     */
    public function index(Request $request)
    {
        $entityId = $this->resolveEntityId($request);

        if (! $entityId) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تحديد شركة المستخدم من التوكن.',
            ], 401);
        }

        $limit  = (int) ($request->integer('limit')  ?: 100);
        $offset = (int) ($request->integer('offset') ?: 0);

        $query = TblCurrencySms::query()
            ->where('entity_id', $entityId);

        if ($request->filled('transfer_type')) {
            $query->where('transfer_type', (int) $request->input('transfer_type'));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', (bool) $request->boolean('is_active'));
        }

        if ($request->filled('sms_account_id')) {
            $query->where('sms_account_id', (int) $request->input('sms_account_id'));
        }

        if ($request->filled('currency_id')) {
            $query->where('currency_id', (int) $request->input('currency_id'));
        }

        $rows = $query
            ->with(['currencyRel', 'smsAccount'])
            ->orderByDesc('id')
            ->offset($offset)
            ->limit($limit)
            ->get();

        $items = $rows->map(fn (TblCurrencySms $r) => $this->mapRule($r));

        return response()->json([
            'success'   => true,
            'entity_id' => $entityId,
            'count'     => $items->count(),
            'data'      => $items,
        ]);
    }

    /* ===================== إضافة قاعدة جديدة ===================== */
    /**
     * POST /api/phon/sms-rules
     */
    public function store(Request $request)
    {
        $entityId = $this->resolveEntityId($request);

        if (! $entityId) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تحديد شركة المستخدم من التوكن.',
            ], 401);
        }

        $data = $request->validate([
            'transfer_type'     => ['required', 'integer', 'in:1,2'],

            'all_accounts'      => ['nullable', 'boolean'],
            'sms_account_id'    => ['nullable', 'integer', 'min:0'], // 👈 نسمح بـ 0

            'all_currencies'    => ['nullable', 'boolean'],
            'currency_id'       => ['nullable', 'integer', 'min:0'], // 👈 0 = كافة العملات

            'amount_min'        => ['required', 'numeric', 'min:0'],
            'amount_max'        => ['required', 'numeric', 'min:0'],
            'commission_amount' => ['required', 'numeric', 'min:0'],

            'is_active'         => ['nullable', 'boolean'],
        ], [
            'transfer_type.required'     => 'اختر نوع العملية (قبض / توريد).',
            'amount_min.required'        => 'ادخل الحد الأدنى للمبلغ.',
            'amount_max.required'        => 'ادخل الحد الأعلى للمبلغ.',
            'commission_amount.required' => 'ادخل قيمة العمولة.',
        ]);

        // 👇 تطبيع قيم "كافة الحسابات" و "كافة العملات"
        $allAccounts   = (bool) ($data['all_accounts']   ?? false);
        $allCurrencies = (bool) ($data['all_currencies'] ?? false);

        // لو أرسل sms_account_id = 0 → نعتبرها كافة الحسابات حتى لو all_accounts مش موجود
        if (array_key_exists('sms_account_id', $data) && (int) $data['sms_account_id'] === 0) {
            $allAccounts = true;
        }

        // لو أرسل currency_id = 0 → نعتبرها كافة العملات حتى لو all_currencies مش موجود
        if (array_key_exists('currency_id', $data) && (int) $data['currency_id'] === 0) {
            $allCurrencies = true;
        }

        // ✅ التحقق من الحساب من جدول tbl_accounts (فقط إذا ليست كافة الحسابات)
        $smsAccountId = null;
        if ($allAccounts) {
            $smsAccountId = 0; // كافة الحسابات
        } else {
            if (! empty($data['sms_account_id'])) {
                $smsAccountId = (int) $data['sms_account_id'];

                if ($smsAccountId > 0) {
                    $existsAcc = TblAccount::query()
                        ->where('entity_id', $entityId)
                        ->where('id', $smsAccountId)
                        ->exists();

                    if (! $existsAcc) {
                        return response()->json([
                            'success' => false,
                            'message' => 'هذا الحساب غير تابع لهذه الشركة.',
                        ], 422);
                    }
                }
            }
        }

        // ✅ التحقق من العملة (فقط إذا ليست كافة العملات)
        if ($allCurrencies) {
            $currencyId = 0; // كافة العملات
        } else {
            $currencyId = isset($data['currency_id']) ? (int) $data['currency_id'] : null;

            if (! is_null($currencyId) && $currencyId > 0) {
                $existsCur = Currency::query()
                    ->where('entity_id', $entityId)
                    ->where('id', $currencyId)
                    ->exists();

                if (! $existsCur) {
                    return response()->json([
                        'success' => false,
                        'message' => 'العملة غير تابعة لهذه الشركة.',
                    ], 422);
                }
            }
        }

        // لو المبالغ انعكست نعكسها (min > max)
        $min = (float) $data['amount_min'];
        $max = (float) $data['amount_max'];
        if ($max < $min) {
            [$min, $max] = [$max, $min];
        }

        $rule = TblCurrencySms::create([
            'entity_id'         => $entityId,
            'transfer_type'     => (int) $data['transfer_type'],
            'all_accounts'      => $allAccounts,
            'sms_account_id'    => $smsAccountId,
            'all_currencies'    => $allCurrencies,
            'currency_id'       => $currencyId,
            'amount_min'        => $min,
            'amount_max'        => $max,
            'commission_amount' => (float) $data['commission_amount'],
            'is_active'         => $data['is_active'] ?? true,
        ]);

        $rule->load(['currencyRel', 'smsAccount']);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة قاعدة عمولة SMS بنجاح.',
            'data'    => $this->mapRule($rule),
        ], 201);
    }

    /* ===================== تعديل قاعدة ===================== */
    /**
     * PUT /api/phon/sms-rules/{rule}
     */
    public function update(Request $request, TblCurrencySms $rule)
    {
        $entityId = $this->resolveEntityId($request);

        if (! $entityId || (int) $rule->entity_id !== (int) $entityId) {
            return response()->json([
                'success' => false,
                'message' => 'لا تملك صلاحية على هذه القاعدة.',
            ], 403);
        }

        $data = $request->validate([
            'transfer_type'     => ['required', 'integer', 'in:1,2'],

            'all_accounts'      => ['nullable', 'boolean'],
            'sms_account_id'    => ['nullable', 'integer', 'min:0'], // 👈 نسمح بـ 0

            'all_currencies'    => ['nullable', 'boolean'],
            'currency_id'       => ['nullable', 'integer', 'min:0'], // 👈 0 = كافة العملات

            'amount_min'        => ['required', 'numeric', 'min:0'],
            'amount_max'        => ['required', 'numeric', 'min:0'],
            'commission_amount' => ['required', 'numeric', 'min:0'],

            'is_active'         => ['nullable', 'boolean'],
        ]);

        $allAccounts   = (bool) ($data['all_accounts']   ?? false);
        $allCurrencies = (bool) ($data['all_currencies'] ?? false);

        // نفس منطق الإدخال: 0 = كافة
        if (array_key_exists('sms_account_id', $data) && (int) $data['sms_account_id'] === 0) {
            $allAccounts = true;
        }

        if (array_key_exists('currency_id', $data) && (int) $data['currency_id'] === 0) {
            $allCurrencies = true;
        }

        // ✅ تحقق الحساب من tbl_accounts (فقط لو ليست كافة الحسابات)
        $smsAccountId = null;
        if ($allAccounts) {
            $smsAccountId = 0;
        } else {
            if (! empty($data['sms_account_id'])) {
                $smsAccountId = (int) $data['sms_account_id'];

                if ($smsAccountId > 0) {
                    $existsAcc = TblAccount::query()
                        ->where('entity_id', $entityId)
                        ->where('id', $smsAccountId)
                        ->exists();

                    if (! $existsAcc) {
                        return response()->json([
                            'success' => false,
                            'message' => 'هذا الحساب غير تابع لهذه الشركة.',
                        ], 422);
                    }
                }
            } else {
                // لو ما فعل "كافة الحسابات" ولم يرسل حساب محدد
                $smsAccountId = null;
            }
        }

        // ✅ تحقق العملة
        if ($allCurrencies) {
            $currencyId = 0;
        } else {
            $currencyId = isset($data['currency_id']) ? (int) $data['currency_id'] : null;

            if (! is_null($currencyId) && $currencyId > 0) {
                $existsCur = Currency::query()
                    ->where('entity_id', $entityId)
                    ->where('id', $currencyId)
                    ->exists();

                if (! $existsCur) {
                    return response()->json([
                        'success' => false,
                        'message' => 'العملة غير تابعة لهذه الشركة.',
                    ], 422);
                }
            }
        }

        $min = (float) $data['amount_min'];
        $max = (float) $data['amount_max'];
        if ($max < $min) {
            [$min, $max] = [$max, $min];
        }

        $rule->update([
            'transfer_type'     => (int) $data['transfer_type'],
            'all_accounts'      => $allAccounts,
            'sms_account_id'    => $smsAccountId,
            'all_currencies'    => $allCurrencies,
            'currency_id'       => $currencyId,
            'amount_min'        => $min,
            'amount_max'        => $max,
            'commission_amount' => (float) $data['commission_amount'],
            'is_active'         => $data['is_active'] ?? $rule->is_active,
        ]);

        $rule->load(['currencyRel', 'smsAccount']);

        return response()->json([
            'success' => true,
            'message' => 'تم تعديل قاعدة عمولة SMS بنجاح.',
            'data'    => $this->mapRule($rule),
        ]);
    }

    /* ===================== حذف قاعدة ===================== */
    /**
     * DELETE /api/phon/sms-rules/{rule}
     */
    public function destroy(Request $request, TblCurrencySms $rule)
    {
        $entityId = $this->resolveEntityId($request);

        if (! $entityId || (int) $rule->entity_id !== (int) $entityId) {
            return response()->json([
                'success' => false,
                'message' => 'لا تملك صلاحية على هذه القاعدة.',
            ], 403);
        }

        $id = $rule->id;

        $rule->delete();

        return response()->json([
            'success'   => true,
            'message'   => 'تم حذف قاعدة عمولة SMS بنجاح.',
            'entity_id' => $entityId,
            'id'        => $id,
        ]);
    }
}
