<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class PillarsCheck
{
    public bool $ok = false;

    /** @var string[] */
    public array $errors = [];

    public string $message = '';
}
