<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class Queries
{
    /* -------------------------------------------------------------
     * أي شيء كان يعتمد session_name استُبدل بـ entity_id مباشرة.
     * ------------------------------------------------------------- */

public static function findMembershipAndEmployeeId(
    int $entityId,
    string $groupJid,
    string $senderFromJid
): array {
    $row = DB::table('wa_group_members as gm')
        ->join('wa_groups as g', 'g.id', '=', 'gm.group_id')
        ->where('gm.member_jid', $senderFromJid)
        ->where('g.group_jid',  $groupJid)
        ->where('g.entity_id',  $entityId)
        ->where('gm.entity_id', $entityId)
        ->where('g.allow_in_group', 1)
        ->where('gm.active', 1)
        // إن كان الحقل في gm فاستبدل g.employee_id بـ gm.employee_id
        ->selectRaw('TRY_CONVERT(int, g.employee_id) AS employee_id')
        // ->selectRaw("CASE WHEN g.employee_id REGEXP '^-?[0-9]+$'
        //                  THEN CAST(g.employee_id AS SIGNED)
        //                  ELSE NULL
        //             END AS employee_id")
        ->first();

    $allowed = ($row !== null);

    // نحافظ على كون employee_id قد تكون null بشكل طبيعي
    $employeeId = null;
    if ($row !== null) {
        $eid = $row->employee_id; // قد يأتي كـ string من SQL Server
        $employeeId = is_null($eid) ? null : (is_numeric($eid) ? (int) $eid : null);
    }

    return [
        'allowed'     => $allowed,
        'employee_id' => $employeeId,
    ];
}




    public static function getGroupEntityNameForSender(int $entityId, string $groupJid): ?string
    {
        try {
            $val = DB::table('wa_groups as g')
                ->where('g.entity_id', $entityId)
                ->where('g.group_jid', $groupJid)
                ->limit(1)
                ->value('g.entity_name');

            $val = is_string($val) ? trim($val) : null;
            return $val !== '' ? $val : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupEntityNameForSender error: ' . $e->getMessage(), [
                'groupJid' => $groupJid, 'entityId' => $entityId
            ]);
            return null;
        }
    }

    /** @return 1|2|null */
    public static function getGroupTransferTypeForSender(int $entityId, string $groupJid): ?int
    {
        try {
            $v = DB::table('wa_groups as g')
                ->where('g.entity_id', $entityId)
                ->where('g.group_jid', $groupJid)
                ->limit(1)
                ->value('g.transfer_type');

            $v = is_numeric($v) ? (int) $v : null;
            return ($v === 1 || $v === 2) ? $v : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupTransferTypeForSender error: ' . $e->getMessage(), [
                'groupJid' => $groupJid, 'entityId' => $entityId
            ]);
            return null;
        }
    }

    public static function getGroupAccountNameForSender(int $entityId, string $groupJid): ?string
    {
        try {
            $val = DB::table('wa_groups as g')
                ->where('g.entity_id', $entityId)
                ->where('g.group_jid', $groupJid)
                ->limit(1)
                ->value('g.account_name');

            $val = is_string($val) ? trim($val) : null;
            return $val !== '' ? $val : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupAccountNameForSender error: ' . $e->getMessage(), [
                'groupJid' => $groupJid, 'entityId' => $entityId
            ]);
            return null;
        }
    }

    public static function getGroupAccountMsisdnForSender(int $entityId, string $groupJid): ?string
    {
        if ($entityId <= 0 || $groupJid === '') return null;

        try {
            $val = DB::table('wa_groups as g')
                ->where('g.entity_id', $entityId)
                ->where('g.group_jid', $groupJid)
                ->limit(1)
                ->value('g.account_msisdn');

            $val = is_string($val) ? trim($val) : null;
            return $val !== '' ? $val : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupAccountMsisdnForSender error: ' . $e->getMessage(), [
                'entityId' => $entityId, 'groupJid' => $groupJid,
            ]);
            return null;
        }
    }

    public static function getGroupCurrencyByJid(string $groupJid): ?string
    {
        if ($groupJid === '') return null;

        try {
            $val = DB::table('wa_groups as g')
                ->where('g.group_jid', $groupJid)
                ->where('g.allow_in_group', 1)
                ->limit(1)
                ->value('g.currency');

            if (!is_string($val)) return null;
            $trim = trim($val);
            return $trim !== '' ? strtoupper($trim) : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupCurrencyByJid error: ' . $e->getMessage(), ['groupJid' => $groupJid]);
            return null;
        }
    }

    /** كان: resolveCurrencyAliasForGroup(sessionName, originalInput) */
    public static function resolveCurrencyAliasForGroup(int $entityId, string $originalInput): ?string
    {
        $original = trim($originalInput);
        if ($original === '') return null;

        try {
            $column = self::collate('ea.original'); // يضمن مقارنة عربية غير حساسة
            $currencyName = DB::table('expression_aliases as ea')
                ->leftJoin('currencies as c', 'c.id', '=', 'ea.currency_id')
                ->where('ea.entity_id', $entityId)
                ->whereRaw("UPPER(LTRIM(RTRIM($column))) = UPPER(LTRIM(RTRIM(?)))", [$original])
                ->limit(1)
                ->value('c.currencie_name');

            $currencyName = is_string($currencyName) ? trim($currencyName) : null;
            return $currencyName !== '' ? $currencyName : null;
        } catch (\Throwable $e) {
            Log::error('[db] resolveCurrencyAliasForGroup error: ' . $e->getMessage(), [
                'entityId' => $entityId, 'original' => $original
            ]);
            return null;
        }
    }

    /**
     * كان: resolveTargetsForTransfer(sessionName, groupJid, currency, amount)
     * @return array{id:int,target:string,alt_target:string}|null
     */
    public static function resolveTargetsForTransfer(
        int $entityId,
        string $groupJid,
        ?string $currency,
        float $amount,
        int $operationType
    ): ?array {
        if ($entityId <= 0 || $groupJid === '') return null;

        // نظّف المبلغ (إزالة فواصل/مسافات)
        if (is_string($amount)) {
            $amount = preg_replace('/[,\s]/', '', $amount);
        }
        if (!is_numeric($amount)) return null;
        $amt = (float) $amount;

        try {
            // 1) احصل على group_id أولاً
            $groupId = DB::table('wa_groups')
                ->where('entity_id', $entityId)
                ->where('group_jid', $groupJid)
                ->value('id');

            if (!$groupId) {
                return null;
            }

            // 2) إن وُجد اسم عملة، حوّله إلى currency_id قبل الفلترة
            $currencyId = null;
            $cur = trim((string) ($currency ?? ''));
            if ($cur !== '') {
                $currencyId = self::findCurrencyId($entityId, $cur);
            }

            // 3) ابنِ الاستعلام بدون OR داخل JOIN
            $q = DB::table('tbltargat as t')
                ->leftJoin('currencies as c', 'c.id', '=', 't.currency_id')
                ->where('t.entity_id', $entityId)
                ->where(function ($q) use ($groupId, $operationType) {
                    $q->where('t.wa_group_id', $groupId)
                      ->orWhereNull('t.wa_group_id');
    //                 ->orWhere(function ($q) use ($operationType) {
    //       $q->whereNull('t.wa_group_id')
    //         ->where('t.operation_type', $operationType);
    //   });
    
                })
                // العملة: إمّا لا شرط، أو (NULL أو تطابق الـ id)
                ->when(true, function ($q) use ($currencyId) {
                    $q->where(function ($q) use ($currencyId) {
                        $q->whereNull('t.currency_id');
                        if ($currencyId !== null) {
                            $q->orWhere('t.currency_id', $currencyId);
                        }
                    });
                })
                // المقارنات بحسب comparison_type_id
                ->where(function ($q) use ($amt) {
                    $q->where(function ($q) use ($amt) {
                        $q->where('t.comparison_type_id', 1)
                          ->where('t.amount', '<=', $amt);
                    })->orWhere(function ($q) use ($amt) {
                        $q->where('t.comparison_type_id', 2)
                          ->where('t.amount', '>=', $amt);
                    })->orWhere(function ($q) {
                        $q->where('t.comparison_type_id', 3);
                    })->orWhere(function ($q) use ($amt) {
                        $q->where('t.comparison_type_id', 4)
                          ->where('t.amount', '<=', $amt)
                          ->where('t.amount_max', '>=', $amt);
                    });
                })
                // نفس ترتيب الاختيار
                ->orderByRaw('CASE WHEN t.wa_group_id = ? THEN 1 ELSE 0 END DESC', [$groupId])
                ->orderByRaw('CASE t.comparison_type_id WHEN 4 THEN 0 WHEN 1 THEN 1 WHEN 2 THEN 2 WHEN 3 THEN 3 ELSE 4 END ASC')
                ->orderByRaw('COALESCE(t.amount, 0) DESC')
                ->orderByRaw('COALESCE(t.amount_max, 0) ASC')
                ->limit(1)
                ->select([
                    't.id',
                    DB::raw('t.original_party  as target'),
                    DB::raw('t.alternate_party as alt_target'),
                ]);

            $row = $q->first();

            if (!$row) return null;

            $target = trim((string) ($row->target ?? ''));
            $alt    = trim((string) ($row->alt_target ?? ''));

            if ($target === '' && $alt === '') return null;

            return [
                'id'         => (int) ($row->id ?? 0),
                'target'     => $target,
                'alt_target' => $alt,
            ];
        } catch (\Throwable $e) {
            Log::error('[db] resolveTargetsForTransfer error: ' . $e->getMessage(), [
                'entityId' => $entityId, 'groupJid' => $groupJid,
                'currency' => $currency, 'amount' => $amount
            ]);
            return null;
        }
    }

    public static function matchCurrencyNameForEntity(int $entityId, string $currencyName): ?string
    {
        $name = trim($currencyName);
        if ($name === '') return null;

        try {
            $column = self::collate('c.currencie_name');
            $result = DB::table('currencies as c')
                ->where('c.entity_id', $entityId)
                ->whereRaw("UPPER(LTRIM(RTRIM($column))) = UPPER(LTRIM(RTRIM(?)))", [$name])
                ->limit(1)
                ->value('c.currencie_name');

            $result = is_string($result) ? trim($result) : null;
            return $result !== '' ? $result : null;
        } catch (\Throwable $e) {
            Log::error('[db] matchCurrencyNameForEntity error: ' . $e->getMessage(), [
                'entityId' => $entityId, 'name' => $name
            ]);
            return null;
        }
    }

    public static function findCurrencyByPartialNameForEntity(int $entityId, string $rawInput): ?string
    {
        $term = trim($rawInput);
        if ($term === '') return null;

        try {
            // ORDER BY يبدأ بالتطابق من البداية ثم الأقصر
            $result = DB::table('currencies as c')
                ->where('c.entity_id', $entityId)
                ->where('c.currencie_name', 'like', '%' . $term . '%')
                ->orderByRaw("CASE WHEN c.currencie_name LIKE ? THEN 0 ELSE 1 END", [trim($term) . '%'])
                ->orderByRaw('LEN(c.currencie_name) ASC') // SQL Server; على MySQL تُترجم تلقائيًا
                ->limit(1)
                ->value('c.currencie_name');

            $result = is_string($result) ? trim($result) : null;
            return $result !== '' ? $result : null;
        } catch (\Throwable $e) {
            Log::error('[db] findCurrencyByPartialNameForEntity error: ' . $e->getMessage(), [
                'entityId' => $entityId, 'term' => $term
            ]);
            return null;
        }
    }


    
    // --------------------------------------- العمولة -----------------------------
    /** يرجّع العمولة (commission_amount) حسب الكيان/المجموعة/العملة/المبلغ */
public static function resolveCommissionForTransfer(
    int $entityId,
    string $groupJid,
    ?string $currency,
    float $amount
): ?float {
    try {
        if ($entityId <= 0 || $groupJid === '' || $currency === null || trim($currency) === '') {
            return null; // لازم مطابقة صارمة للعملة والمجموعة
        }

        $curNameCol = self::collate('c.currencie_name'); // نفس أسلوبك في التطابق غير الحساس

        // نأخذ الصف المطابق بشرط أن يقع المبلغ بين min/max شمولياً
        // ولو تعددت النتائج، نختار الأضيق نطاقاً ثم الأعلى min
        $val = DB::table('currency_commissions as cc')
            ->join('wa_groups as g', 'g.id', '=', 'cc.group_id')
            ->join('currencies as c', 'c.id', '=', 'cc.currency_id')
            ->where('cc.entity_id', $entityId)
            ->where('cc.is_active', 1)
            ->where('g.group_jid', $groupJid)
            ->whereRaw("UPPER(LTRIM(RTRIM($curNameCol))) = UPPER(LTRIM(RTRIM(?)))", [trim($currency)])
            // amount بين [amount_min, amount_max] شمولياً
            ->where('cc.amount_min', '<=', $amount)
            ->where('cc.amount_max', '>=', $amount)
            // فضّل الأضيق نطاقاً، ثم الأكبر min
            ->orderByRaw('(cc.amount_max - cc.amount_min) ASC')
            ->orderBy('cc.amount_min', 'DESC')
            ->limit(1)
            ->value('cc.commission_amount');

        return is_numeric($val) ? (float) $val : null;
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransfer error: '.$e->getMessage(), [
            'entityId' => $entityId,
            'groupJid' => $groupJid,
            'currency' => $currency,
            'amount'   => $amount,
        ]);
        return null;
    }
}

/**
 * مرحلة ثانية: لو لم نجد عمولة مباشرة للعملة،
 * نبحث عن قواعد currency_id=0 (لكلّ العملات) بحساب المبلغ بالريال اليمني.
 * ترجع:
 *  - commission_amount_input: العمولة مكافِئة بعملة الإدخال (للخصم المباشر)
 *  - rate: سعر التحويل المستخدم (null إن كانت العملة ريال)
 *  - commission_amount_yer: العمولة بالريال (للسجلّات)
 */
public static function resolveCommissionForTransferGlobal(
    int $entityId,
    string $groupJid,
    ?string $currency,
    float $amount
): ?array {
    try {
        if ($entityId <= 0 || $groupJid === '' || $currency === null || trim($currency) === '' || $amount <= 0) {
            return null;
        }

        // حوّل المبلغ إلى ريال يمني إن لزم
        $rate = null;
        $amountYer = $amount;

        if (!self::isYER($currency)) {
            $rate = self::findRateForEntityCurrencyName($entityId, $currency);
            if ($rate === null || $rate <= 0) {
                return null; // لا يمكن الحساب بدون سعر
            }
            $amountYer = $amount * $rate;
        }

        // ابحث عن قاعدة عمولة عامة للعملات (currency_id = 0)
        $val = DB::table('currency_commissions as cc')
            ->join('wa_groups as g', 'g.id', '=', 'cc.group_id')
            ->where('cc.entity_id', $entityId)
            ->where('cc.is_active', 1)
            ->where('g.group_jid', $groupJid)
            ->where('cc.currency_id', 0) // لكلّ العملات
            ->where('cc.amount_min', '<=', $amountYer)
            ->where('cc.amount_max', '>=', $amountYer)
            // الأضيق نطاقًا ثم الأكبر min
            ->orderByRaw('(cc.amount_max - cc.amount_min) ASC')
            ->orderBy('cc.amount_min', 'DESC')
            ->limit(1)
            ->value('cc.commission_amount');

        if (!is_numeric($val)) {
            return null;
        }

        $commissionYer = (float)$val;
        $commissionInput = ($rate && $rate > 0) ? ($commissionYer / $rate) : $commissionYer;

        return [
            'commission_amount_input' => (float)$commissionInput,
            'rate' => $rate,
            'commission_amount_yer' => (float)$commissionYer,
        ];
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransferGlobal error: '.$e->getMessage(), [
            'entityId' => $entityId, 'groupJid' => $groupJid,
            'currency' => $currency, 'amount' => $amount
        ]);
        return null;
    }
}

/** المرحلة 3: (عملة محددة) مع قواعد عمومية للمجموعات
 *  cc.group_id -> wa_groups.cg (group_jid = '0')
 *  + التحقق أن المجموعة المُرسلة موجودة لنفس الـ entity (EXISTS على wa_groups g)
 */
public static function resolveCommissionForTransferGroupZero(
    int $entityId,
    string $groupJid,
    ?string $currency,
    float $amount,
    int $transfer_type
): ?float {
    try {
        if ($entityId <= 0 || $groupJid === '' || $currency === null || trim($currency) === '' || $amount <= 0) {
            return null;
        }

        $curNameCol = self::collate('c.currencie_name');

        $val = DB::table('currency_commissions as cc')
            ->join('currencies as c', 'c.id', '=', 'cc.currency_id') // نحافظ على ربط العملة للاسم
            ->where('cc.entity_id', $entityId)
            ->where('cc.is_active', 1)
            ->where('cc.group_id', 0)                                // 👈 بدل الـJOIN على wa_groups
            ->where('cc.transfer_type', $transfer_type)                                // 👈 بدل الـJOIN على wa_groups
            ->whereExists(function ($q) use ($entityId, $groupJid) {  // تأكيد أن المجموعة المُرسلة موجودة لنفس الكيان
                $q->select(DB::raw(1))
                ->from('wa_groups as g')
                ->where('g.entity_id', $entityId)
                ->where('g.group_jid', $groupJid)
                ->limit(1);
            })
            ->whereRaw("UPPER(LTRIM(RTRIM($curNameCol))) = UPPER(LTRIM(RTRIM(?)))", [trim($currency)])
            ->where('cc.amount_min', '<=', $amount)
            ->where('cc.amount_max', '>=', $amount)
            ->orderByRaw('(cc.amount_max - cc.amount_min) ASC')
            ->orderBy('cc.amount_min', 'DESC')
            ->limit(1)
            ->value('cc.commission_amount');


        return is_numeric($val) ? (float) $val : null;
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransferGroupZero error: '.$e->getMessage(), [
            'entityId' => $entityId, 'groupJid' => $groupJid, 'currency' => $currency, 'amount' => $amount
        ]);
        return null;
    }
}

/** المرحلة 4: (لكلّ العملات currency_id=0) مع قواعد عمومية للمجموعات
 *  تحويل إلى ريال إن كانت العملة أجنبية، ثم مطابقة النطاق، ثم إرجاع العمولة مكافئة بعملة الإدخال.
 */
public static function resolveCommissionForTransferGlobalGroupZero(
    int $entityId,
    string $groupJid,
    ?string $currency,
    float $amount,
    int $transfer_type
): ?array {
    try {
        if ($entityId <= 0 || $groupJid === '' || $currency === null || trim($currency) === '' || $amount <= 0) {
            return null;
        }

        // 1) حوّل المبلغ إلى ريال يمني إن لزم
        $rate = null;
        $amountYer = $amount;

        if (!self::isYER($currency)) {
            $rate = self::findRateForEntityCurrencyName($entityId, $currency);
            if ($rate === null || $rate <= 0) {
                return null;
            }
            $amountYer = $amount * $rate;
        }

        // 2) ابحث عن قاعدة عمومية: cc.currency_id = 0 و cg.group_jid = '0'
        $val = DB::table('currency_commissions as cc')
            ->where('cc.entity_id', $entityId)
            ->where('cc.is_active', 1)
            ->where('cc.group_id', 0)           // 👈 قاعدة عامة للمجموعات
            ->where('cc.currency_id', 0)
            ->where('cc.transfer_type', $transfer_type)           // 👈 لكلّ العملات
            ->whereExists(function ($q) use ($entityId, $groupJid) {
                $q->select(DB::raw(1))
                ->from('wa_groups as g')
                ->where('g.entity_id', $entityId)
                ->where('g.group_jid', $groupJid)
                ->limit(1);
            })
            ->where('cc.amount_min', '<=', $amountYer)
            ->where('cc.amount_max', '>=', $amountYer)
            ->orderByRaw('(cc.amount_max - cc.amount_min) ASC')
            ->orderBy('cc.amount_min', 'DESC')
            ->limit(1)
            ->value('cc.commission_amount');


        if (!is_numeric($val)) {
            return null;
        }

        $commissionYer    = (float) $val;
        $commissionInput  = ($rate && $rate > 0) ? ($commissionYer / $rate) : $commissionYer;

        return [
            'commission_amount_input' => (float) $commissionInput, // للخصم بعملة الإدخال
            'rate'                    => $rate,                    // null لو كانت العملة ريال
            'commission_amount_yer'   => (float) $commissionYer,   // للقيود/التشخيص
        ];
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransferGlobalGroupZero error: '.$e->getMessage(), [
            'entityId' => $entityId, 'groupJid' => $groupJid, 'currency' => $currency, 'amount' => $amount
        ]);
        return null;
    }
}


    /* ======================= مساعدات داخلية ======================= */

    /**
     * يُضيف COLLATE عربي غير حساس عند استخدام sqlsrv فقط.
     */
    private static function collate(string $column): string
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlsrv') {
            // Arabic_100_CI_AI = Case Insensitive + Accent Insensitive
            return "$column COLLATE Arabic_100_CI_AI";
        }
        return $column; // MySQL/pgsql…
    }

    /**
     * يحوّل اسم العملة إلى currency_id لنفس الكيان.
     */
    private static function findCurrencyId(int $entityId, string $name): ?int
    {
        $name = trim($name);
        if ($name === '') return null;

        $column = self::collate('currencie_name');

        $id = DB::table('currencies')
            ->where('entity_id', $entityId)
            ->whereRaw("UPPER(LTRIM(RTRIM($column))) = UPPER(LTRIM(RTRIM(?)))", [$name])
            ->value('id');

        return is_numeric($id) ? (int) $id : null;
    }


/** تطبيع بسيط للنص العربي للمقارنات */
private static function normalizeArabic(string $s): string
{
    $s = trim($s);
    if ($s === '') return '';
    $s = preg_replace('/\s+/u', ' ', $s) ?? $s;
    // إزالة التشكيل ومحارف اتجاه
    $s = preg_replace('/[\x{064B}-\x{065F}\x{200f}\x{200e}\x{202a}-\x{202e}]/u', '', $s) ?? $s;
    // توحيد: آ/أ/إ→ا ، ى→ي
    $s = strtr($s, ['آ'=>'ا','أ'=>'ا','إ'=>'ا','ى'=>'ي']);
    return mb_strtolower($s, 'UTF-8');
}

private static function isYER(string $name): bool
{
    return self::normalizeArabic($name) === self::normalizeArabic('ريال يمني');
}

/** يرجّع آخر rate لعملة محددة بالاسم ضمن نفس الكيان */
public static function findRateForEntityCurrencyName(int $entityId, string $currencyName): ?float
{
    $currencyName = trim($currencyName);
    if ($currencyName === '') return null;

    try {
        $col = self::collate('c.currencie_name');
        $q = DB::table('tblcurrency_rates as r')
            ->join('currencies as c', 'c.id', '=', 'r.currency_id')
            ->where('r.entity_id', $entityId)
            ->whereRaw("UPPER(LTRIM(RTRIM($col))) = UPPER(LTRIM(RTRIM(?)))", [$currencyName])
            // اختر الأحدث (عدّل حسب حقولك المتاحة)
            ->orderByRaw('COALESCE(r.updated_at, r.created_at) DESC')
            ->orderBy('r.id', 'DESC')
            ->limit(1)
            ->value('r.rate');

        return (is_numeric($q) && (float)$q > 0) ? (float)$q : null;
    } catch (\Throwable $e) {
        Log::error('[db] findRateForEntityCurrencyName error: '.$e->getMessage(), [
            'entityId' => $entityId, 'currencyName' => $currencyName
        ]);
        return null;
    }
}




}

