<?php

declare(strict_types=1);

namespace App\Services\SharedMessageAnalysis;

enum ArabicCurrency: string
{
    case YemeniRiyal = 'ريال يمني';
    case Saudi       = 'سعودي';
    case Dollar      = 'دولار';
}
