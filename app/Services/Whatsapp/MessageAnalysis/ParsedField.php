<?php
namespace App\Services\Whatsapp\MessageAnalysis;

enum ParsedField: string {
    case SenderName = 'sender_name';
    case SenderMobile = 'sender_mobile';
    case RecName = 'rec_name';
    case RecMobile = 'rec_mobile';
    case Amount = 'amount';
    case Currency = 'currency';
    case Provider = 'provider';
    case Note = 'note';
    case CommissionDeducted = 'commission_deducted';
}
