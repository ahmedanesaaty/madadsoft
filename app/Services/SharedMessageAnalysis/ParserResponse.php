<?php

declare(strict_types=1);

namespace App\Services\SharedMessageAnalysis;


final class ParserResponse
{
    /** @var ParsedData */
    public ParsedData $data;

    /** @var string[] */
    public array $warnings;

    /** @var float */
    public float $confidence;
}

