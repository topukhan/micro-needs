<?php

namespace App\Enums;

enum PaymentStatus: int
{
    case TO_PAY = 1;
    case PAID = 2;
    case CANCELED = 3;

    public function getLabel(): string
    {
        return match ($this) {
            self::TO_PAY => 'To Pay',
            self::PAID => 'Paid',
            self::CANCELED => 'Canceled',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::TO_PAY => 'warning',
            self::PAID => 'success',
            self::CANCELED => 'danger',
        };
    }

    public static function getOptions(): array
    {
        return [
            self::TO_PAY->value => self::TO_PAY->getLabel(),
            self::PAID->value => self::PAID->getLabel(),
            self::CANCELED->value => self::CANCELED->getLabel(),
        ];
    }
}
