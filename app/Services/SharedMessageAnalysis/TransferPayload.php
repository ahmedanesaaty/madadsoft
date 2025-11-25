<?php

declare(strict_types=1);

namespace App\Services\SharedMessageAnalysis;

final class TransferPayload
{
    public ?string $from_contact  = null;
    public ?int $account_id  = null;

    public ?string $whats_account = null;

    public ?float    $amount   = null;
    public ?string $currency = null; // ⬅️ قد تكون null

    public ?string $sender_name   = null;
    public ?string $rec_name      = null;
    public ?string $rec_mobile    = null;
    public ?string $sender_mobile = null;
    public ?string $target        = null;
    public ?string $alt_target    = null;
    public ?string $note          = null;
    public ?float $commission_amount = null;
    public ?int   $commission_deducted   = 1; // إن أردت أيضاً


    public ?string $org_msg = null;

    /** @var array<int,mixed> مكافئ warnings: any[] */
    public array $warnings = [];

    public float $confidence = 0.0;

    /** مكافئ 1 | 2 ؛ 1=قبض، 2=توريد */
    public int $transfer_type = 1;

    /** مكافئ message_type: number */
    public int $message_type = 0;

    /** مكافئ status: number */
    public int $status = 0;
}
