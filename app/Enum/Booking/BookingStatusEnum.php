<?php

namespace App\Enum\Booking;

enum BookingStatusEnum: string
{
    case ACTIVE = 'active';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Активен',
            self::CANCELED => 'Отменен',
        };
    }

    public static function options(): array
    {
        return array_map(fn($case) => [
            'label' => $case->label(),
            'value' => $case->value,
        ], self::cases());
    }

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
