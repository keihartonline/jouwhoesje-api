<?php

namespace KeihartOnline\JouwHoesjeApi\Enums;

enum OrderStatusEnum: string
{
    case NEW = 'new';
    case SUBMITTED = 'submitted';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return self::getLabel($this);
    }

    public static function getLabel(self $value): string
    {
        return match ($value) {
            self::NEW => 'Nieuw',
            self::SUBMITTED => 'Overgedragen',
            self::PROCESSING => 'In behandeling',
            self::SHIPPED => 'Verzonden',
            self::CANCELED => 'Geannuleerd',
        };
    }

    public function shortLabel(): string
    {
        return self::getShortLabel($this);
    }

    public static function getShortLabel(self $value): string
    {
        return match ($value) {
            self::NEW => 'Nieuw',
            self::SUBMITTED => 'Overgedr.',
            self::PROCESSING => 'Bezig',
            self::SHIPPED => 'Verzonden',
            self::CANCELED => 'Geann.',
        };
    }

    public function isMinimal(self $other): bool
    {
        return $this->rank() >= $other->rank();
    }

    public function isNext(self $other): bool
    {
        return ($this->rank() + 1) === $other->rank();
    }

    private function rank(): int
    {
        return match ($this) {
            self::NEW => 0,
            self::SUBMITTED => 1,
            self::PROCESSING => 2,
            self::SHIPPED => 3,
            self::CANCELED => -1,
        };
    }
}
