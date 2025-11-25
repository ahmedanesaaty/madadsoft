<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TblTargatSms;
use App\Models\TblAccount;      // 👈 بدّلنا SmsAccount بـ TblAccount
use App\Models\Currency;
use App\Models\ComparisonType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TblTargatSmsController extends Controller
{
    /**
     * استخراج entity_id من التوكن (نفس المنطق المعتمد)
     */
    protected function resolveEntityId(Request $request): ?int
    {
        $user = $request->user('accounts');

        if (! $user) {
            $user = $request->user();
        }

        if (! $user) {
            $user = Auth::user();
        }

        if (! $user) {
            return null;
        }

        $entityId =
            ($user->entity_id               ?? null)
            ?? (optional($user->entity)->id ?? null)
            ?? (optional($user->currentTeam)->id ?? null)
            ?? ($user->current_team_id      ?? null);

        if (! $entityId) {
            $fromRequest = (int) $request->input('entity_id', 0);
            if ($fromRequest > 0) {
                $entityId = $fromRequest;
            }
        }

        return $entityId ? (int) $entityId : null;
    }

    /* ===================== مساعدات فورمات ===================== */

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

    /**
     * تحويل سجل واحد لشكل JSON مرتب
     */
    protected function mapRow(TblTargatSms $row): array
    {
        $comparison    = $row->comparisonType;
        $currency      = $row->currencyRel;
        $account       = $row->smsAccount;

        $allAccounts   = (bool) $row->all_accounts || (int)$row->sms_account_id === 0;
        $allCurrencies = (int) $row->currency_id === 0;

        return [
            'id'                      => $row->id,
            'entity_id'               => (int) ($row->entity_id ?? 0),

            'transfer_type'           => (int) $row->transfer_type,
            'transfer_type_label'     => match ((int) $row->transfer_type) {
                1       => 'قبض',
                2       => 'توريد',
                default => 'غير محدد',
            },

            'comparison_type_id'      => $row->comparison_type_id,
            'comparison_type_code'    => $comparison?->code,
            'comparison_type_label'   => $comparison?->label_ar,

            'all_accounts'            => $allAccounts,
            'sms_account_id'          => $row->sms_account_id,
            'sms_account_name'        => $allAccounts
                ? '— كافة الحسابات —'
                : ($account?->account_name ?? '—'),

            'all_currencies'          => $allCurrencies,
            'currency_id'             => $row->currency_id,
            'currency_name'           => $allCurrencies
                ? '— كافة العملات —'
                : ($currency?->currencie_name ?? '—'),

            'amount'                  => $row->amount !== null ? (float) $row->amount : null,
            'amount_max'              => $row->amount_max !== null ? (float) $row->amount_max : null,
            'amount_label'            => $this->formatAmount($row->amount),
            'amount_max_label'        => $this->formatAmount($row->amount_max),
            'amount_rule_label'       => $row->amount_rule_label,

            'original_party'          => $row->original_party,
            'alternate_party'         => $row->alternate_party,

            'created_at'              => optional($row->created_at)->toDateTimeString(),
            'updated_at'              => optional($row->updated_at)->toDateTimeString(),
        ];
    }

    /* ===================== جلب القواعد ===================== */

    public function index(Request $request)
    {
        $entityId = $this->resolveEntityId($request);

        if (! $entityId) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تحديد شركة المستخدم من التوكن.',
            ], 401);
        }

        $rows = TblTargatSms::query()
            ->where(function ($q) use ($entityId) {
                $q->where('entity_id', $entityId)
                  ->orWhereNull('entity_id');
            })
            ->with(['comparisonType', 'currencyRel', 'smsAccount'])
            ->orderByDesc('id')
            ->get();

        $items = $rows->map(fn (TblTargatSms $r) => $this->mapRow($r));

        return response()->json([
            'success'   => true,
            'entity_id' => $entityId,
            'count'     => $items->count(),
            'data'      => $items,
        ]);
    }

    /* ===================== إضافة قاعدة جديدة ===================== */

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
            'transfer_type'      => ['required', 'integer', 'in:1,2'],
            'comparison_type_id' => ['required', 'integer'],

            'all_accounts'       => ['nullable', 'boolean'],
            'sms_account_id'     => ['nullable', 'integer'],

            'all_currencies'     => ['nullable', 'boolean'],
            'currency_id'        => ['nullable', 'integer', 'min:0'],

            'amount'             => ['required', 'numeric', 'min:0'],
            'amount_max'         => ['nullable', 'numeric', 'min:0'],

            'original_party'     => ['nullable', 'string', 'max:255'],
            'alternate_party'    => ['nullable', 'string', 'max:255'],
        ], [
            'transfer_type.required'      => 'اختر نوع العملية (قبض / توريد).',
            'comparison_type_id.required' => 'اختر نوع مقارنة المبلغ.',
            'amount.required'             => 'ادخل قيمة المبلغ.',
        ]);

        $comparison = ComparisonType::find($data['comparison_type_id']);
        if (! $comparison) {
            return response()->json([
                'success' => false,
                'message' => 'نوع المقارنة المحدد غير موجود.',
            ], 422);
        }
        $code = $comparison->code;

        // 🔹 الحسابات
        $allAccounts = (bool) ($data['all_accounts'] ?? false);
        $smsAccountId = null;

        if ($allAccounts) {
            $smsAccountId = 0; // نخزن 0 = كافة الحسابات
        } else {
            if (! empty($data['sms_account_id'])) {
                $smsAccountId = (int) $data['sms_account_id'];

                $account = TblAccount::query()
                    ->where('id', $smsAccountId)
                    ->where('entity_id', $entityId)
                    ->first();

                if (! $account) {
                    return response()->json([
                        'success' => false,
                        'message' => 'الحساب المحدد غير موجود لهذه الشركة.',
                    ], 422);
                }
            } else {
                $smsAccountId = 0; // لو ما أرسل حساب وخيار كافة الحسابات مفصول، نخليها 0 احتياطًا
            }
        }

        // 🔹 العملات
        $allCurrencies = (bool) ($data['all_currencies'] ?? false);
        if ($allCurrencies) {
            $currencyId = 0;
        } else {
            $currencyId = isset($data['currency_id']) ? (int) $data['currency_id'] : 0;

            if ($currencyId > 0) {
                $existsCur = Currency::query()
                    ->where('entity_id', $entityId)
                    ->where('id', $currencyId)
                    ->exists();

                if (! $existsCur) {
                    return response()->json([
                        'success' => false,
                        'message' => 'العملة المحددة غير تابعة لهذه الشركة.',
                    ], 422);
                }
            }
        }

        // 🔹 المبالغ
        $amount    = (float) $data['amount'];
        $amountMax = isset($data['amount_max']) ? (float) $data['amount_max'] : null;

        if ($code === 'between') {
            if ($amountMax === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'يجب إدخال المبلغ (إلى) في حالة "بين".',
                ], 422);
            }

            if ($amountMax < $amount) {
                [$amount, $amountMax] = [$amountMax, $amount];
            }
        } else {
            $amountMax = null;
        }

        $row = TblTargatSms::create([
            'entity_id'          => $entityId,
            'transfer_type'      => (int) $data['transfer_type'],
            'comparison_type_id' => (int) $data['comparison_type_id'],
            'all_accounts'       => $allAccounts,
            'sms_account_id'     => $smsAccountId,
            'currency_id'        => $currencyId,
            'amount'             => $amount,
            'amount_max'         => $amountMax,
            'original_party'     => $data['original_party']  ?? null,
            'alternate_party'    => $data['alternate_party'] ?? null,
        ]);

        $row->load(['comparisonType', 'currencyRel', 'smsAccount']);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة بديل الجهة SMS بنجاح.',
            'data'    => $this->mapRow($row),
        ], 201);
    }

    /* ===================== تعديل قاعدة ===================== */

    public function update(Request $request, TblTargatSms $rule)
    {
        $entityId = $this->resolveEntityId($request);

        if (! $entityId || (int) $rule->entity_id !== (int) $entityId) {
            return response()->json([
                'success' => false,
                'message' => 'لا تملك صلاحية على هذه القاعدة.',
            ], 403);
        }

        $data = $request->validate([
            'transfer_type'      => ['required', 'integer', 'in:1,2'],
            'comparison_type_id' => ['required', 'integer'],

            'all_accounts'       => ['nullable', 'boolean'],
            'sms_account_id'     => ['nullable', 'integer'],

            'all_currencies'     => ['nullable', 'boolean'],
            'currency_id'        => ['nullable', 'integer', 'min:0'],

            'amount'             => ['required', 'numeric', 'min:0'],
            'amount_max'         => ['nullable', 'numeric', 'min:0'],

            'original_party'     => ['nullable', 'string', 'max:255'],
            'alternate_party'    => ['nullable', 'string', 'max:255'],
        ]);

        $comparison = ComparisonType::find($data['comparison_type_id']);
        if (! $comparison) {
            return response()->json([
                'success' => false,
                'message' => 'نوع المقارنة المحدد غير موجود.',
            ], 422);
        }
        $code = $comparison->code;

        $allAccounts = (bool) ($data['all_accounts'] ?? false);
        $smsAccountId = null;

        if ($allAccounts) {
            $smsAccountId = 0;
        } else {
            if (! empty($data['sms_account_id'])) {
                $smsAccountId = (int) $data['sms_account_id'];

                $account = TblAccount::query()
                    ->where('id', $smsAccountId)
                    ->where('entity_id', $entityId)
                    ->first();

                if (! $account) {
                    return response()->json([
                        'success' => false,
                        'message' => 'الحساب المحدد غير موجود لهذه الشركة.',
                    ], 422);
                }
            } else {
                $smsAccountId = 0;
            }
        }

        $allCurrencies = (bool) ($data['all_currencies'] ?? false);
        if ($allCurrencies) {
            $currencyId = 0;
        } else {
            $currencyId = isset($data['currency_id']) ? (int) $data['currency_id'] : 0;

            if ($currencyId > 0) {
                $existsCur = Currency::query()
                    ->where('entity_id', $entityId)
                    ->where('id', $currencyId)
                    ->exists();

                if (! $existsCur) {
                    return response()->json([
                        'success' => false,
                        'message' => 'العملة المحددة غير تابعة لهذه الشركة.',
                    ], 422);
                }
            }
        }

        $amount    = (float) $data['amount'];
        $amountMax = isset($data['amount_max']) ? (float) $data['amount_max'] : null;

        if ($code === 'between') {
            if ($amountMax === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'يجب إدخال المبلغ (إلى) في حالة "بين".',
                ], 422);
            }

            if ($amountMax < $amount) {
                [$amount, $amountMax] = [$amountMax, $amount];
            }
        } else {
            $amountMax = null;
        }

        $rule->update([
            'transfer_type'      => (int) $data['transfer_type'],
            'comparison_type_id' => (int) $data['comparison_type_id'],
            'all_accounts'       => $allAccounts,
            'sms_account_id'     => $smsAccountId,
            'currency_id'        => $currencyId,
            'amount'             => $amount,
            'amount_max'         => $amountMax,
            'original_party'     => $data['original_party']  ?? $rule->original_party,
            'alternate_party'    => $data['alternate_party'] ?? $rule->alternate_party,
        ]);

        $rule->load(['comparisonType', 'currencyRel', 'smsAccount']);

        return response()->json([
            'success' => true,
            'message' => 'تم تعديل بديل الجهة SMS بنجاح.',
            'data'    => $this->mapRow($rule),
        ]);
    }

    /* ===================== حذف قاعدة ===================== */

    public function destroy(Request $request, TblTargatSms $rule)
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
            'message'   => 'تم حذف بديل الجهة SMS بنجاح.',
            'entity_id' => $entityId,
            'id'        => $id,
        ]);
    }
}
