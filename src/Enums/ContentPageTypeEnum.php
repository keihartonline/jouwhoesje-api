<?php

namespace KeihartOnline\JouwHoesjeApi\Enums;

enum ContentPageTypeEnum: string
{
    case NAME = 'name';
    case PHOTO = 'photo';
    case LOGO = 'logo';
    case PET = 'pet';
    case WEDDING = 'wedding';

    public function label(): string
    {
        return match ($this) {
            self::NAME => 'Naampagina',
            self::PHOTO => 'Fotopagina',
            self::LOGO => 'Logopagina',
            self::PET => 'Huisdierpagina',
            self::WEDDING => 'Trouwfotopagina',
        };
    }
}
