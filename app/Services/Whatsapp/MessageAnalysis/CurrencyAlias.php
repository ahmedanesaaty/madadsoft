<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class CurrencyAlias
{
    /**
     * ✅ مفاتيح القوائم تستخدم قيمة enum لضمان التطابق الدقيق
     * @var array<string, string[]>
     */
    private const STRICT_PHRASES = [
        ArabicCurrency::YemeniRiyal->value => [
            'يمني', 'يمنى', 'ريال يمني', 'ريال-يمني', 'ر ي', 'ر.ي',
            'yer', 'yemeni', 'yemen riyal', 'ryal yemeni',
        ],
        ArabicCurrency::Saudi->value => [
            'سعودي', 'ريال سعودي', 'ريال-سعودي', 'ر س', 'ر.س',
            'sar', 'saudi', 'saudi riyal',
        ],
        ArabicCurrency::Dollar->value => [
            'دولار', 'دولار امريكي', 'دولار أمريكي',
            'us dollar', 'u.s. dollar', 'us-dollar', 'united states dollar',
            'usd', 'dollar',
        ],
    ];

    /**
     * Record<ArabicCurrency->value, Set<string>>
     * نمثل الـ Set كمصفوفة associative: ['normalized' => true]
     * @var array<string, array<string,bool>>|null
     */
    private static ?array $NORMALIZED_SETS = null;

    public static function fallbackCurrencyAlias(?string $userInput): ?ArabicCurrency
    {
        if ($userInput === null || $userInput === '') {
            return null;
        }

        $norm = self::normalizeBase((string) $userInput);
        self::ensureNormalizedSets();

        foreach (self::$NORMALIZED_SETS as $arabicName => $set) {
            if (isset($set[$norm])) {
                return ArabicCurrency::from($arabicName);
            }
        }
        return null;
    }

    public static function _debugNormalizeCurrency(?string $input): string
    {
        return self::normalizeBase($input ?? '');
    }

    /* ---------------------- Internals ---------------------- */

    private static function ensureNormalizedSets(): void
    {
        if (self::$NORMALIZED_SETS !== null) {
            return;
        }
        self::$NORMALIZED_SETS = [];
        foreach (self::STRICT_PHRASES as $arabicName => $phrases) {
            $set = [];
            foreach ($phrases as $p) {
                $set[self::normalizeBase($p)] = true;
            }
            self::$NORMALIZED_SETS[$arabicName] = $set;
        }
    }

    private static function normalizeBase(string $s): string
    {
        if ($s === '') {
            return '';
        }
        $x = $s;
        $x = (string) preg_replace('/\x{0640}+/u', '', $x);                                   // حذف التطويل
        $x = (string) preg_replace('/[\x{0617}-\x{061A}\x{064B}-\x{0652}]/u', '', $x);        // حذف التشكيل
        $x = (string) preg_replace('/[أإآ]/u', 'ا', $x);                                      // توحيد الألف
        $x = (string) preg_replace('/ى/u', 'ي', $x);                                          // توحيد ى → ي
        $x = mb_strtolower($x, 'UTF-8');                                                      // toLower
        $x = (string) preg_replace('/[_\-\x{2013}\x{2014}]+/u', ' ', $x);                     // شرطات → مسافات
        $x = (string) preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $x);                            // رموز → مسافات
        $x = (string) preg_replace('/\s+/u', ' ', trim($x));                                  // تقليص المسافات
        return $x;
    }
}
