<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class BuildContext
{
    /** مكافئ isGroup: boolean */
    public bool $isGroup = false;

    /** مكافئ from: string */
    public string $from = '';

    /** مكافئ author?: string */
    public ?string $author = null;

    /** مكافئ pushname?: string */
    public ?string $pushname = null;

    /** مكافئ chatName?: string */
    public ?string $chatName = null;

    /** مكافئ text: string */
    public string $text = '';

    /** مكافئ chatId?: string (group_jid) */
    public ?string $chatId = null;

    public ?int $entity_id = null;
    public ?int $account_id = null;


}
