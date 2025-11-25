<?php

declare(strict_types=1);

namespace App\Services\Sms\MessageAnalysis;

final class BuildContext
{

    public string $msgText = '';
    public string $sender_mobile = '';
    public ?int $entity_id = null;

}
