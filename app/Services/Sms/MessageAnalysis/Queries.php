<?php

declare(strict_types=1);

namespace App\Services\Sms\MessageAnalysis;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class Queries{
        public static function getAccountCurrencyByPhoneNumber(string $phone_number, int $entity_id): ?string
    {
        if ($entity_id === '' || $phone_number === '') return null;

        try {
            $val = DB::table('sms_accounts as s')
                ->leftJoin('currencies as c', 'c.id', '=', 's.currency_id')
                ->where('s.entity_id ', $entity_id )   // ضع رقم الحساب هنا
                ->where('s.phone_number ', $phone_number )   // ضع رقم الحساب هنا
                ->value('c.currencie_name');


            if (!is_string($val)) return null;
            $trim = trim($val);
            return $trim !== '' ? strtoupper($trim) : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupCurrencyByJid error: ' . $e->getMessage(), ['groupJid' => $phone_number]);
            return null;
        }
    }


        /** @return 1|2|null */
    public static function getAccountTransferTypeForSender(string $phone_number, int $entity_id): ?int
    {
        try {
            $v = DB::table('sms_accounts as s')
                ->where('s.entity_id', $entity_id)
                ->where('s.phone_number', $phone_number)
                ->limit(1)
                ->value('s.transfer_type');

            $v = is_numeric($v) ? (int) $v : null;
            return ($v === 1 || $v === 2) ? $v : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupTransferTypeForSender error: ' . $e->getMessage(), [
                'groupJid' => $phone_number, 'entityId' => $entity_id
            ]);
            return null;
        }
    }

        public static function getAccountIDForSender(int $entityId, string $phone_number): ?int
        {
            try {
                $val = DB::table('sms_accounts as s')
                    ->where('s.entity_id', $entityId)
                    ->where('s.phone_number', $phone_number)
                    ->limit(1)
                    ->value('s.account_id'); // وتعمل لها (int) أو تتركها كما هي

                return $val !== null ? (int) $val : null;
            } catch (\Throwable $e) {
                Log::error('[db] getAccountIDForSender error: ' . $e->getMessage(), [
                    'phone_number' => $phone_number,
                    'entityId'     => $entityId,
                ]);
                return null;
            }
}


        public static function getAccountTargetNameForSender(int $entityId, string $phone_number): ?string
    {
        try {
            $val = DB::table('sms_accounts as s')
                ->where('s.entity_id', $entityId)
                ->where('s.phone_number', $phone_number)
                ->limit(1)
                ->value('s.target_name');

            $val = is_string($val) ? trim($val) : null;
            return $val !== '' ? $val : null;
        } catch (\Throwable $e) {
            Log::error('[db] getGroupEntityNameForSender error: ' . $e->getMessage(), [
                'groupJid' => $phone_number, 'entityId' => $entityId
            ]);
            return null;
        }
    }



    






}



