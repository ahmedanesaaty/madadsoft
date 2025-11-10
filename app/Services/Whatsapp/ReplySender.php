<?php

declare(strict_types=1);

namespace App\Services\Whatsapp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReplySender
{
    /**
     * إرسال رد لواجهة الواتساب عبر HTTP بالقيم فقط.
     *
     * @param  string      $url          مثال: http://host:port/api/reply
     * @param  string      $session      مثال: e_6__wa_5
     * @param  string      $chatId       JID للمحادثة (group أو فردي)
     * @param  string|null $quotedId     رسالة نقتبسها (يمكن null)
     * @param  string      $text         نص الرد
     * @param  string      $authMode     bearer | header | none (افتراضي bearer)
     * @param  string|null $bearerToken  لو authMode = bearer
     * @param  string|null $sharedSecret لو authMode = header (X-Shared-Secret)
     * @param  int         $timeout      بالثواني (افتراضي 20)
     * @param  array       $meta         ميتاداتا اختيارية للّوج (مثل ['entity'=>..,'wa'=>..])
     * @return array{ok:bool,status:int,message_id:?string,response:mixed}
     */
    public static function sendReply(
        string $url,
        string $session,
        string $chatId,
        ?string $quotedId,
        string $text,
        string $authMode = 'bearer',
        ?string $bearerToken = null,
        ?string $sharedSecret = null,
        int $timeout = 20,
        array $meta = [],
    ): array {
        // نبني الجسم
        $body = [
            'session_name' => $session,
            'chat_id'      => $chatId,
            'quoted_id'    => $quotedId,
            'text'         => $text,
        ];

        try {
            // تهيئة Http Client
            $http = Http::withOptions(['timeout' => $timeout])->acceptJson();

            // المصادقة
            $mode = strtolower($authMode ?: 'bearer');
            if ($mode === 'bearer' && !empty($bearerToken)) {
                $http = $http->withToken($bearerToken, 'Bearer');
            } elseif ($mode === 'header' && !empty($sharedSecret)) {
                $http = $http->withHeaders([
                    'X-Shared-Secret' => $sharedSecret,
                    'x-shared-secret' => $sharedSecret,
                ]);
            }

            // الإرسال
            $resp = $http->asJson()->post($url, $body);
            $ok   = (bool) $resp->json('ok');
            $mid  = $resp->json('message_id');

            if ($resp->successful() && $ok === true) {
                Log::channel('inbound')->info('inbound.reply_ok', [
                    'reply_mid' => $mid,
                    'to'        => $chatId,
                    'session'   => $session,
                    'mode'      => $mode,
                ] + $meta);

                if (PHP_SAPI === 'cli') {
                    $out = new \Symfony\Component\Console\Output\ConsoleOutput();
                    $out->writeln("\x1b[32mReply sent OK\x1b[0m to {$chatId} (session={$session}), reply_mid={$mid}");
                }

                return [
                    'ok'         => true,
                    'status'     => $resp->status(),
                    'message_id' => $mid,
                    'response'   => $resp->json(),
                ];
            }

            // فشل منطقي من الـ API
            Log::channel('inbound')->error('inbound.reply_fail', [
                'status' => $resp->status(),
                'body'   => $resp->body(),
                'sent'   => $body,
                'url'    => $url,
                'mode'   => $mode,
            ] + $meta);

            if (PHP_SAPI === 'cli') {
                $out = new \Symfony\Component\Console\Output\ConsoleOutput();
                $out->writeln("\x1b[31mReply failed\x1b[0m status={$resp->status()} body=" . $resp->body());
            }

            return [
                'ok'         => false,
                'status'     => $resp->status(),
                'message_id' => $mid,
                'response'   => $resp->json(),
            ];
            
        } catch (\Throwable $e) {
         

            Log::channel('inbound')->error('inbound.reply_error', [
                'error' => $e->getMessage(),
                'url'   => $url,
                'sent'  => $body,
            ] + $meta);

            if (PHP_SAPI === 'cli') {
                $out = new \Symfony\Component\Console\Output\ConsoleOutput();
                $out->writeln("\x1b[31mReply exception:\x1b[0m " . $e->getMessage());
            }

            return [
                'ok'         => false,
                'status'     => 0,
                'message_id' => null,
                'response'   => null,
            ];
        }
    }
}
