<?php

namespace KeihartOnline\JouwHoesjeApi\Enums;

enum ContentPageTypeEnum: string
{
    case NAME = 'name';

    public function label(): string
    {
        return match ($this) {
            self::NAME => 'Naampagina',
        };
    }
}
