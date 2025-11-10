<?php

namespace App\Services\Whatsapp\MessageAnalysis;


class TransferParserStrictHelpers {

    private const ALIASES = [
    'sender_name' => ['المرسل', 'اسم المرسل', 'مرسل'],
    'rec_name' => ['المستلم', 'اسم المستلم', 'مستلم'],
    'sender_mobile' => ['هاتف المرسل', 'جوال المرسل', 'رقم المرسل'],
    'rec_mobile' => ['هاتف المستلم', 'جوال المستلم', 'رقم المستلم'],
    'amount' => ['المبلغ', 'القيمة', 'قيمة التحويل'],
    'currency' => ['العملة', 'العمله', 'عملة'],
    'note' => ['ملاحظة', 'ملاحظه', 'ملاحظات'],
    'commission_deducted' => ['العمولة', 'العموله', 'عمولة', 'عموله'],
];

    /** @var array<string, ParsedField> خريطة مبنية وقت التشغيل من ALIASES */
private static array $KEY_MAP_CACHE = [];

/** @var array<int, array{regex:string, enum:ParsedField, raw:string}> */
private static array $ALIAS_PREFIXERS = [];

        /** @return array<string, ParsedField> */
protected static function keyMap(): array
{
    if (self::$KEY_MAP_CACHE) {
        return self::$KEY_MAP_CACHE;
    }

    $map = [];
    foreach (self::ALIASES as $fieldValue => $words) {
        // fieldValue مثل 'sender_name' يجب أن يطابق ParsedField::from(...)
        $enum = ParsedField::from($fieldValue);
        foreach ((array)$words as $w) {
            $norm = self::normalizeKey((string)$w);
            if ($norm === '') continue;

            // المفتاح الأساسي
            $map[$norm] = $enum;

            // دعم تلقائي لتبديل (ه ↔ ة) في نهاية الكلمة بدون إضافة يدوية
            if (preg_match('/[هة]$/u', $norm)) {
                $alt = preg_replace('/ه$/u', 'ة', $norm);
                if ($alt !== null) $map[$alt] = $enum;
                $alt = preg_replace('/ة$/u', 'ه', $norm);
                if ($alt !== null) $map[$alt] = $enum;
            }
        }
    }

    return self::$KEY_MAP_CACHE = $map;
}

    protected static function normalizeKey(string $s): string
{
    $s = preg_replace('/\s+/u', ' ', trim($s)) ?? '';
    // إزالة تشكيل ومحارف تحكم شائعة
    $s = preg_replace('/[\x{064B}-\x{065F}\x{200f}\x{200e}\x{202a}-\x{202e}]/u', '', $s) ?? $s;
    // توحيد بعض الحروف العربية (آ/أ/إ → ا) و(ى → ي)
    $s = strtr($s, ['آ'=>'ا','أ'=>'ا','إ'=>'ا','ى'=>'ي']);
    return $s;
}

    protected static function toLatinDigits(string $s): string
    {
        static $mapAr = ['٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9'];
        static $mapFa = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'];
        $s = strtr($s, $mapAr);
        $s = strtr($s, $mapFa);
        return $s;
    }

    protected static function normalizeLines(string $text): array
    {
        $t = self::toLatinDigits((string) $text);
        $t = (string) preg_replace('/[\x{200f}\x{200e}\x{202a}-\x{202e}]/u', '', $t);
        $t = (string) preg_replace('/[﹕：]+/u', ':', $t);
        $t = str_replace("\r\n", "\n", $t);

        $lines = explode("\n", $t);
        $out   = [];
        foreach ($lines as $l) {
            $l = (string) preg_replace('/\s+/u', ' ', trim($l));
            if ($l !== '') $out[] = $l;
        }
        return $out;
    }

    protected static function isQuadArabicName(string $v): bool
    {
        $parts = array_values(array_filter(preg_split('/\s+/u', trim($v)) ?: []));
        if (count($parts) < 4) return false;
        foreach ($parts as $w) {
            if (!preg_match('/^[\x{0621}-\x{064A}]+$/u', $w)) return false;
        }
        return true;
    }

    protected static function parseAmount(string $v): ?string
{
    // 1) حوّل الأرقام العربية/الفارسية إلى لاتينية
    $s = trim(self::toLatinDigits($v));
    if ($s === '') return null;

    // 2) أبقِ فقط الأرقام وفواصل الكسور الشائعة: النقطة، الفاصلة، والفاصلة العشرية العربية U+066B (٫)
    $s = preg_replace('/[^\d.,\x{066B}]/u', '', $s) ?? '';
    if ($s === '') return null;

    // 3) طبّع الفاصلة العشرية العربية إلى نقطة
    $s = str_replace("\x{066B}", '.', $s);

    // 4) حدِّد الفاصل العشري الفعلي (آخر نقطة أو فاصل)
    $lastDot   = strrpos($s, '.');
    $lastComma = strrpos($s, ',');
    $decPos = max($lastDot !== false ? $lastDot : -1, $lastComma !== false ? $lastComma : -1);

    if ($decPos >= 0) {
        $intPart  = preg_replace('/\D/u', '', substr($s, 0, $decPos)) ?? '';
        $fracPart = preg_replace('/\D/u', '', substr($s, $decPos + 1)) ?? '';

        if ($intPart === '' && $fracPart === '') return null;

        // أزل أصفار المقدمة من الجزء الصحيح مع الحفاظ على "0" إن لزم
        $intPart = ltrim($intPart, '0');
        if ($intPart === '') $intPart = '0';

        // إن لم توجد خانات كسر بعد الفاصل نُعيد الجزء الصحيح فقط
        if ($fracPart === '') return $intPart;

        // مخرجات موحّدة بفاصل نقطة
        return $intPart . '.' . $fracPart;
    }

    // لا يوجد فاصل عشري: أزل أي شيء غير رقم
    $digits = preg_replace('/\D/u', '', $s) ?? '';
    if ($digits === '') return null;

    $digits = ltrim($digits, '0');
    return $digits === '' ? '0' : $digits;
}


    protected static function hasErrorWarnings(array $warnings): bool
    {
        foreach ($warnings as $w) {
            if (str_starts_with($w, 'E_')) return true;
        }
        return false;
    }

    protected static function normalizeCommissionType(?string $v): ?int
{
    if ($v === null) return null;
    $s = trim(mb_strtolower($v, 'UTF-8'));

    // تبسيط بعض الحروف: (آ/أ/إ → ا) و(ى → ي)
    $s = strtr($s, ['آ'=>'ا','أ'=>'ا','إ'=>'ا','ى'=>'ي']);

    if ($s === 'صافي')  return 0; // COMMISSION_NET
    if ($s === 'منها')  return 1; // COMMISSION_INCLUDED

    // دعم أرقام مباشرة إن أرسِلَت JSONياً أو اختصارات
    if ($s === '0' || $s === 'net')     return 0;
    if ($s === '1' || $s === 'included')return 1;

    return null; // قيمة غير مفهومة → نتركها فارغة
}



/**
 * يبني مصفوفة Regex لمطابقة الأسطر التي تبدأ بمفتاح (حتى بدون :)
 * كل عنصر: ['regex' => '/^...$/u', 'enum' => ParsedField::X, 'raw' => 'النص الخام للمفتاح']
 */
protected static function aliasPrefixers(): array
{
    if (self::$ALIAS_PREFIXERS) {
        return self::$ALIAS_PREFIXERS;
    }

    $rows = [];
    foreach (self::ALIASES as $fieldValue => $words) {
        $enum = ParsedField::from($fieldValue);

        // أنشئ قائمة مرادفات خام + أشكال (ه↔ة) عند نهاية الكلمة
        $variants = [];
        foreach ((array)$words as $raw) {
            $raw = trim((string)$raw);
            if ($raw === '') continue;

            $variants[$raw] = true;

            if (preg_match('/[هة]$/u', $raw)) {
                $alt = preg_replace('/ه$/u', 'ة', $raw);
                if ($alt !== null) $variants[$alt] = true;
                $alt = preg_replace('/ة$/u', 'ه', $raw);
                if ($alt !== null) $variants[$alt] = true;
            }
        }

        foreach (array_keys($variants) as $raw) {
            // ^<raw>\s*(?::|：|﹕)?\s*(.*)$  ← نلتقط القيمة في المجموعة (1)
            $pattern = '/^' . preg_quote($raw, '/') . '\s*(?::|：|﹕)?\s*(.*)$/u';
            $rows[] = ['regex' => $pattern, 'enum' => $enum, 'raw' => $raw];
        }
    }

    // فضّل المطابقات الأطول أولاً (مثل "هاتف المستلم" قبل "هاتف")
    usort($rows, function ($a, $b) {
        return mb_strlen($b['raw'], 'UTF-8') <=> mb_strlen($a['raw'], 'UTF-8');
    });

    return self::$ALIAS_PREFIXERS = $rows;
}

/** @return string[] مفاتيح الخريطة مرتبة من الأطول للأقصر */
protected static function mapKeysByLength(): array
{
    static $sorted = null;
    if ($sorted !== null) return $sorted;

    $keys = array_keys(self::keyMap());
    usort($keys, fn($a, $b) => mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8'));
    return $sorted = $keys;
}

/** نمط Alternation لكل المفاتيح المُطبَّعة، مع كاش داخلي */
protected static function keysAltPattern(): string
{
    static $alt = null;
    if ($alt !== null) return $alt;

    $parts = array_map(fn($k) => preg_quote($k, '/'), self::mapKeysByLength());
    return $alt = '(?:' . implode('|', $parts) . ')';
}

}