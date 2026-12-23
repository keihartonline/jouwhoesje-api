<?php

namespace KeihartOnline\JouwHoesjeApi\Enums;

enum ContentPageTypeEnum: string
{
    case NAME = 'name';
    case PHOTO = 'photo';

    public function label(): string
    {
        return match ($this) {
            self::NAME => 'Naampagina',
            self::PHOTO => 'Fotopagina',
        };
    }
}
