<?php

namespace App\Listeners;

use App\Events\SendOTP;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\WhatsAppService;

class SendOtpListener
{
    /**
     * Create the event listener.
     */
    protected WhatsAppService $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Handle the event.
     */
    public function handle(SendOTP $event): void
    {
        //
        $account=$event->account;

        $response = $this->whatsAppService->sendMessage(
            $account->phone,$account->otp_code
        );
   //     dd($account,$response);
        // return response()->json($response);
    }
}
