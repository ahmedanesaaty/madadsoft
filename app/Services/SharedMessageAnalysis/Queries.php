<?php

declare(strict_types=1);

namespace App\Services\SharedMessageAnalysis;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class Queries{
    
    
    /** كان: resolveCurrencyAliasForGroup(sessionName, originalInput) */
    public static function resolveCurrencyAlias(int $entityId, string $originalInput): ?string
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

    public static function getAccountNameById(int $entityId, int $accountId): ?string
{
    try {
        $val = DB::table('tbl_accounts as a')
            ->where('a.entity_id', $entityId)
            ->where('a.id', $accountId)     // 👈 مطابقة id مع $accountId
            ->limit(1)
            ->value('a.account_name');

        $val = is_string($val) ? trim($val) : null;

        return $val !== '' ? $val : null;
    } catch (\Throwable $e) {
        Log::error('[db] getAccountNameById error: ' . $e->getMessage(), [
            'entityId'  => $entityId,
            'accountId' => $accountId,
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
        int $accountId,
        ?string $currency,
        float $amount,
        int $operationType
    ): ?array {
        if ($entityId <= 0 || $accountId <= 0) return null;

        // نظّف المبلغ (إزالة فواصل/مسافات)
        if (is_string($amount)) {
            $amount = preg_replace('/[,\s]/', '', $amount);
        }
        if (!is_numeric($amount)) return null;
        $amt = (float) $amount;

        try {
            // 1) احصل على group_id أولاً
            // $accountId = DB::table('sms_accounts')
            //     ->where('entity_id', $entityId)
            //     ->where('phone_number', $phone_number)
            //     ->value('id');

            if (!$accountId) {
                return null;
            }

            // 2) إن وُجد اسم عملة، حوّله إلى currency_id قبل الفلترة
            $currencyId = null;
            $cur = trim((string) ($currency ?? ''));
            if ($cur !== '') {
                $currencyId = self::findCurrencyId($entityId, $cur);
            }

           


            // 3) ابنِ الاستعلام بدون OR داخل JOIN
            $q = DB::table('tbltargatsms as t')
                ->leftJoin('currencies as c', 'c.id', '=', 't.currency_id')
                ->where('t.entity_id', $entityId)
                ->where(function ($q) use ($accountId, $operationType) {
                    $q->where('t.sms_account_id', $accountId)
                      ->orWhere('t.sms_account_id', 0); 
    //                 ->orWhere(function ($q) use ($operationType) {
    //       $q->whereNull('t.sms_account_id')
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
                ->orderByRaw('CASE WHEN t.sms_account_id = ? THEN 1 ELSE 0 END DESC', [$accountId])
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
                'entityId' => $entityId, 'accountId' => $accountId,
                'currency' => $currency, 'amount' => $amount
            ]);
            return null;
        }
    }



        // --------------------------------------- العمولة -----------------------------
/**
 * يرجّع العمولة (commission_amount) حسب الكيان/الحساب/العملة/المبلغ
 */
public static function resolveCommissionForTransfer(
    int $entityId,
    int $accountId,
    ?string $currency,
    float $amount
): ?float {
    try {
        if (
            $entityId <= 0 ||
            $accountId <= 0 ||
            $currency === null ||
            trim($currency) === '' ||
            $amount <= 0
        ) {
            return null; // لازم مطابقة صارمة للعملة والحساب
        }

        $curNameCol = self::collate('c.currencie_name'); // نفس أسلوب التطابق غير الحساس

        $val = DB::table('tblcurrency_sms as ts')
            ->join('currencies as c', 'c.id', '=', 'ts.currency_id')
            ->where('ts.entity_id', $entityId)
            ->where('ts.is_active', 1)
            ->where('ts.sms_account_id', $accountId) // 👈 بدل join على sms_accounts + phone_number
            ->whereRaw(
                "UPPER(LTRIM(RTRIM($curNameCol))) = UPPER(LTRIM(RTRIM(?)))",
                [trim($currency)]
            )
            ->where('ts.amount_min', '<=', $amount)
            ->where('ts.amount_max', '>=', $amount)
            ->orderByRaw('(ts.amount_max - ts.amount_min) ASC')
            ->orderBy('ts.amount_min', 'DESC')
            ->limit(1)
            ->value('ts.commission_amount');

        return is_numeric($val) ? (float) $val : null;
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransfer error: '.$e->getMessage(), [
            'entityId'  => $entityId,
            'accountId' => $accountId,
            'currency'  => $currency,
            'amount'    => $amount,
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
    int $accountId,
    ?string $currency,
    float $amount
): ?array {
    try {
        if (
            $entityId <= 0 ||
            $accountId <= 0 ||
            $currency === null ||
            trim($currency) === '' ||
            $amount <= 0
        ) {
            return null;
        }

        // حوّل المبلغ إلى ريال يمني إن لزم
        $rate      = null;
        $amountYer = $amount;

        if (!self::isYER($currency)) {
            $rate = self::findRateForEntityCurrencyName($entityId, $currency);
            if ($rate === null || $rate <= 0) {
                return null; // لا يمكن الحساب بدون سعر
            }
            $amountYer = $amount * $rate;
        }

        // قاعدة عمولة عامة للعملات (currency_id = 0) مرتبطة بنفس الحساب
        $val = DB::table('tblcurrency_sms as ts')
            ->where('ts.entity_id', $entityId)
            ->where('ts.is_active', 1)
            ->where('ts.sms_account_id', $accountId) // 👈 اعتماد accountId مباشرة
            ->where('ts.currency_id', 0)            // لكل العملات
            ->where('ts.amount_min', '<=', $amountYer)
            ->where('ts.amount_max', '>=', $amountYer)
            ->orderByRaw('(ts.amount_max - ts.amount_min) ASC')
            ->orderBy('ts.amount_min', 'DESC')
            ->limit(1)
            ->value('ts.commission_amount');

        if (!is_numeric($val)) {
            return null;
        }

        $commissionYer   = (float) $val;
        $commissionInput = ($rate && $rate > 0) ? ($commissionYer / $rate) : $commissionYer;

        return [
            'commission_amount_input' => (float) $commissionInput,
            'rate'                    => $rate,
            'commission_amount_yer'   => (float) $commissionYer,
        ];
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransferGlobal error: '.$e->getMessage(), [
            'entityId'  => $entityId,
            'accountId' => $accountId,
            'currency'  => $currency,
            'amount'    => $amount,
        ]);
        return null;
    }
}


/** المرحلة 3: (عملة محددة) مع قواعد عمومية للمجموعات
 *  قواعد عامة: ts.sms_account_id = 0 + transfer_type + العملة + النطاق
 */
public static function resolveCommissionForTransferGroupZero(
    int $entityId,
    int $accountId,
    ?string $currency,
    float $amount,
    int $transfer_type
): ?float {
    try {
        if (
            $entityId <= 0 ||
            $accountId <= 0 ||
            $currency === null ||
            trim($currency) === '' ||
            $amount <= 0
        ) {
            return null;
        }

        $curNameCol = self::collate('c.currencie_name');

        $val = DB::table('tblcurrency_sms as ts')
            ->join('currencies as c', 'c.id', '=', 'ts.currency_id') // للحفاظ على اسم العملة
            ->where('ts.entity_id', $entityId)
            ->where('ts.is_active', 1)
            ->where('ts.sms_account_id', 0)                 // 👈 قاعدة عامة للمجموعات
            ->where('ts.transfer_type', $transfer_type)      // 👈 نوع العملية (قبض/توريد)
            ->whereRaw(
                "UPPER(LTRIM(RTRIM($curNameCol))) = UPPER(LTRIM(RTRIM(?)))",
                [trim($currency)]
            )
            ->where('ts.amount_min', '<=', $amount)
            ->where('ts.amount_max', '>=', $amount)
            ->orderByRaw('(ts.amount_max - ts.amount_min) ASC')
            ->orderBy('ts.amount_min', 'DESC')
            ->limit(1)
            ->value('ts.commission_amount');

        return is_numeric($val) ? (float) $val : null;
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransferGroupZero error: '.$e->getMessage(), [
            'entityId'      => $entityId,
            'accountId'     => $accountId,
            'currency'      => $currency,
            'amount'        => $amount,
            'transfer_type' => $transfer_type,
        ]);
        return null;
    }
}


/** المرحلة 4: (لكلّ العملات currency_id=0) مع قواعد عمومية للمجموعات
 *  تحويل إلى ريال إن كانت العملة أجنبية، ثم مطابقة النطاق، ثم إرجاع العمولة مكافئة بعملة الإدخال.
 */
public static function resolveCommissionForTransferGlobalGroupZero(
    int $entityId,
    int $accountId,
    ?string $currency,
    float $amount,
    int $transfer_type
): ?array {
    try {
        if (
            $entityId <= 0 ||
            $accountId <= 0 ||
            $currency === null ||
            trim($currency) === '' ||
            $amount <= 0
        ) {
            return null;
        }

        // 1) حوّل المبلغ إلى ريال يمني إن لزم
        $rate      = null;
        $amountYer = $amount;

        if (!self::isYER($currency)) {
            $rate = self::findRateForEntityCurrencyName($entityId, $currency);
            if ($rate === null || $rate <= 0) {
                return null;
            }
            $amountYer = $amount * $rate;
        }

        // 2) قواعد عمومية: sms_account_id = 0 + currency_id = 0 + نوع العملية
        $val = DB::table('tblcurrency_sms as ts')
            ->where('ts.entity_id', $entityId)
            ->where('ts.is_active', 1)
            ->where('ts.sms_account_id', 0)            // 👈 قاعدة عامة للمجموعات
            ->where('ts.currency_id', 0)               // 👈 لكلّ العملات
            ->where('ts.transfer_type', $transfer_type)
            ->where('ts.amount_min', '<=', $amountYer)
            ->where('ts.amount_max', '>=', $amountYer)
            ->orderByRaw('(ts.amount_max - ts.amount_min) ASC')
            ->orderBy('ts.amount_min', 'DESC')
            ->limit(1)
            ->value('ts.commission_amount');

        if (!is_numeric($val)) {
            return null;
        }

        $commissionYer   = (float) $val;
        $commissionInput = ($rate && $rate > 0) ? ($commissionYer / $rate) : $commissionYer;

        return [
            'commission_amount_input' => (float) $commissionInput, // للخصم بعملة الإدخال
            'rate'                    => $rate,                    // null لو كانت العملة ريال
            'commission_amount_yer'   => (float) $commissionYer,   // للقيود/التشخيص
        ];
    } catch (\Throwable $e) {
        Log::error('[db] resolveCommissionForTransferGlobalGroupZero error: '.$e->getMessage(), [
            'entityId'      => $entityId,
            'accountId'     => $accountId,
            'currency'      => $currency,
            'amount'        => $amount,
            'transfer_type' => $transfer_type,
        ]);
        return null;
    }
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
}