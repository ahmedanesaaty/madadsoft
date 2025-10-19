<?php

namespace App\Services;

use App\Settings\RechargeSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardBalanceService
{
    /**
     * Get current North/South wallet balances based on configured accounts.
     * Uses IFRS ledgers to compute net balance (debit - credit), converted by rate.
     */
    public static function getNorthSouthBalances(?int $entityId = null, ?int $currencyId = null): array
    {
        $settings = app(RechargeSettings::class);

        $northAccountId = $settings->Account_North ?? null;
        $southAccountId = $settings->Account_South ?? null;
        $currencyId = $currencyId ?: ($settings->rech_curreny ?? null);

        // If ledgers table doesn't exist yet, avoid errors and return zeros
        if (!Schema::hasTable('ifrs_ledgers')) {
            return [
                'north' => ['total' => 0.0],
                'south' => ['total' => 0.0],
                'total' => 0.0,
            ];
        }

        return [
            'north' => [
                'total' => self::getAccountBalance($northAccountId, $entityId, $currencyId),
            ],
            'south' => [
                'total' => self::getAccountBalance($southAccountId, $entityId, $currencyId),
            ],
            'total' => self::sumNullable([
                self::getAccountBalance($northAccountId, $entityId, $currencyId),
                self::getAccountBalance($southAccountId, $entityId, $currencyId),
            ]),
        ];
    }

    public static function getAccountBalance(?int $accountId, ?int $entityId = null, ?int $currencyId = null): ?float
    {
        if (!$accountId) {
            return null;
        }

        $debitQuery = DB::table('ifrs_ledgers')
            ->where('post_account', $accountId)
            ->where('entry_type', 'D');

        $creditQuery = DB::table('ifrs_ledgers')
            ->where('post_account', $accountId)
            ->where('entry_type', 'C');

        if ($entityId) {
            $debitQuery->where('entity_id', $entityId);
            $creditQuery->where('entity_id', $entityId);
        }

        if ($currencyId) {
            $debitQuery->where('currency_id', $currencyId);
            $creditQuery->where('currency_id', $currencyId);
        }

        $debit = (float) ($debitQuery->sum(DB::raw('CASE WHEN rate = 0 OR rate IS NULL THEN amount ELSE amount / rate END')) ?: 0);
        $credit = (float) ($creditQuery->sum(DB::raw('CASE WHEN rate = 0 OR rate IS NULL THEN amount ELSE amount / rate END')) ?: 0);

        return $debit - $credit;
    }

    private static function sumNullable(array $values): ?float
    {
        $filtered = array_filter($values, fn ($v) => $v !== null);
        if (empty($filtered)) {
            return null;
        }
        return array_sum($filtered);
    }
}


