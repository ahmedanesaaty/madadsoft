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
        int|float|string $amount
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
                ->where(function ($q) use ($groupId) {
                    $q->where('t.wa_group_id', $groupId)
                      ->orWhereNull('t.wa_group_id');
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
}