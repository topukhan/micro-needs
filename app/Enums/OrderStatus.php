<?php

namespace App\Enums;

enum OrderStatus: int
{
    case PENDING = 1;
    case APPROVED = 2;
    case PROCESSING = 3;
    case DELIVERED = 4;
    case CANCELED = 5;

    public function getLabel(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::APPROVED => 'Approved',
            self::PROCESSING => 'Processing',
            self::DELIVERED => 'Delivered',
            self::CANCELED => 'Canceled',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::APPROVED => 'info',
            self::PROCESSING => 'primary',
            self::DELIVERED => 'success',
            self::CANCELED => 'danger',
        };
    }

    public static function getOptions(): array
    {
        return [
            self::PENDING->value => self::PENDING->getLabel(),
            self::APPROVED->value => self::APPROVED->getLabel(),
            self::PROCESSING->value => self::PROCESSING->getLabel(),
            self::DELIVERED->value => self::DELIVERED->getLabel(),
            self::CANCELED->value => self::CANCELED->getLabel(),
        ];
    }
}
