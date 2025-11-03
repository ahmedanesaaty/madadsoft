<?php

namespace App\Responses;
use TomatoPHP\FilamentSaasPanel\Responses\RegisterResponse as baseRegisterResponse;

class RegisterResponse extends baseRegisterResponse
{
    public function toResponse($request)
    {
        return redirect()->to(route('app.otp'));
    }
}
