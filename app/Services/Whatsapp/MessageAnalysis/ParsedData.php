<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class ParsedData
{
    public ?string $sender_name = null;
    public ?string $sender_mobile = null; 
    public ?string $rec_name = null;
    public ?string $rec_mobile = null;
    
    public float|string|null  $amount = null;
    public ?string $currency = null;
    public ?string $provider = null;
    public ?string $note = null;
    public ?int $commission_deducted = 1;
}




