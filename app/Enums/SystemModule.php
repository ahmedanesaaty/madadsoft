<?php

namespace App\Enums;

enum SystemModule: string
{
    case ACCOUNTING = 'accounting';
    case WHATSAPP_TRANSFERS = 'whatsapp_transfers';
    case CLINICS = 'clinics';
    case HALLS = 'halls';
    case STOCK = 'stock';
    case TRAVEL = 'travel';
    case RECHARGE = 'recharge';
    case WALLET = 'wallet';

    public function getLabel(): string
    {
        return match($this) {
            self::ACCOUNTING => 'النظام التجاري',
            self::WHATSAPP_TRANSFERS => 'حوالات الواتساب',
            self::CLINICS => 'العيادات',
            self::HALLS => 'القاعات',
            self::STOCK => 'المخازن',
            self::TRAVEL => 'السفريات',
            self::RECHARGE => 'الشحن والرصيد',
            self::WALLET => 'المحافظ الإلكترونية',
        };
    }

    public function getIcon(): string
    {
        return match($this) {
            self::ACCOUNTING => 'heroicon-o-calculator',
            self::WHATSAPP_TRANSFERS => 'heroicon-o-chat-bubble-oval-left',
            self::CLINICS => 'heroicon-o-heart',
            self::HALLS => 'heroicon-o-building-office',
            self::STOCK => 'heroicon-o-cube',
            self::TRAVEL => 'heroicon-o-globe-alt',
            self::RECHARGE => 'heroicon-o-bolt',
            self::WALLET => 'heroicon-o-credit-card',
        };
    }

    public function getDescription(): string
    {
        return match($this) {
            self::ACCOUNTING => 'نظام المحاسبة والمبيعات والمشتريات',
            self::WHATSAPP_TRANSFERS => 'إدارة الحوالات عبر الواتساب',
            self::CLINICS => 'إدارة العيادات والحجوزات الطبية',
            self::HALLS => 'إدارة القاعات والمناسبات',
            self::STOCK => 'إدارة المخازن والمنتجات',
            self::TRAVEL => 'إدارة الرحلات والحجوزات السياحية',
            self::RECHARGE => 'خدمات الشحن والرصيد',
            self::WALLET => 'إدارة المحافظ الإلكترونية',
        };
    }

    public static function getAll(): array
    {
        return array_map(fn($case) => [
            'value' => $case->value,
            'label' => $case->getLabel(),
            'icon' => $case->getIcon(),
            'description' => $case->getDescription(),
        ], self::cases());
    }
}
