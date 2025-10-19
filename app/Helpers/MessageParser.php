<?php

namespace App\Helpers;

class MessageParser
{
    public static function parseMessage($originalMessage)
    {
        // إزالة الرموز الزائدة والضبط المبدئي
        $cleanMessage = preg_replace('/[^\p{L}\p{N}\s]/u', '', $originalMessage); // إزالة الرموز الخاصة
        $lines = preg_split('/\r\n|\r|\n/', $cleanMessage); // تقسيم النص إلى أسطر

        // متغيرات النتائج
        $receiver = '';
        $sender = '';
        $amount = 0;

        foreach ($lines as $line) {
            // إذا وجد رقم، اعتبره المبلغ
            if (preg_match('/\b(\d+)\b/', $line, $amountMatch)) {
                $amount = intval($amountMatch[1]);
            }

            // إذا وجد أسماء، قم بتحديد المستلم والمرسل
            $names = self::extractNames($line);
            if (count($names) >= 2) {
                $receiver = $names[0];
                $sender = $names[1];
                break; // انتهينا من تحديد الأسماء
            }
        }

        return [
            'receiver' => $receiver,
            'sender' => $sender,
            'amount' => $amount,
        ];
    }

    private static function extractNames($text)
    {
        // استخراج الأسماء فقط باستخدام Regex
        preg_match_all('/\b[\p{L}\s]{2,}\b/u', $text, $matches);
        return array_map('trim', $matches[0]);
    }
}
