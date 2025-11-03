<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class TransferParser
{
    public static function parseTransferMessage(string $text, ?ParserCtx $ctx = null): ParserResponse
    {
        return TransferParserStrict::parseTransferMessageStrict($text, $ctx);
    }
}
