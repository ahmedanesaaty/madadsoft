<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected string $graphApiToken;
    protected string $graphApiUrl;
    protected string $PhoneNumberId;

    public function __construct()
    {
        $this->graphApiToken = env('GRAPH_API_TOKEN');
        $this->PhoneNumberId = env('PHONE_NUMBER_ID');
        $this->graphApiUrl = 'https://graph.facebook.com/v22.0/';
    }

    public function sendMessage( string $to, string $otp)
    {
        
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->graphApiToken}",
            'Content-Type'  => 'application/json',
        ])->post("{$this->graphApiUrl}{$this->PhoneNumberId}/messages",
        [
            'messaging_product' => 'whatsapp',
            'to' => '967'.$to,
            'type' => 'template',
            'template' => [
                'name' => 'tawasly_otp_code',
                'language' => ['code' => 'ar'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [[
                            'type' => 'text',
                            'text' => $otp // Dynamic OTP
                        ]]
                    ],
                    [
                        'type' => 'button',
                        'sub_type' => 'url',
                        'index' => 0,
                        'parameters' => [[
                            'type' => 'text',
                            'text' => $otp // Dynamic OTP for the copy button
                        ]]
                    ]
                ]
            ]
        ]
       );

        return $response->json();
    }
}
