<?php
namespace App\Services;
use App\Models\License;

class FeatureGate
{
    public static function licensed(int $companyId, string $systemKey): bool
    {
        return License::query()
            ->where('company_id', $companyId)
            ->whereHas('system', fn($q) => $q->where('key', $systemKey))
            ->get()
            ->firstWhere(fn($lic) => $lic->isActive()) !== null;
    }
}
