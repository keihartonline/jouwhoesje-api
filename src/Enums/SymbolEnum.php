<?php

namespace KeihartOnline\JouwHoesjeApi\Enums;

// De volgorde is die van de knoppen op de website
enum SymbolEnum: string
{
    case HEART = '♥';
    case HEART_OUTLINE = '♡';
    case STAR = '★';
    case STAR_OUTLINE = '☆';
    case SMILE = '☺';
    case WINK = '😉';
    case SAD = '☹';
    case SUN = '☀';
    case MOON = '☾';
    case BOLT = '⚡';
    case FLAME = '🔥';
    case FLOWER = '✿';
    case CLOVER = '🍀';
    case BUTTERFLY = '🦋';
    case PAW = '🐾';
    case BALLOON = '🎈';
    case GIFT = '🎁';
    case TROPHY = '🏆';
    case CROWN = '♛';
    case CHECK = '✓';

    public static function characters(): string
    {
        return implode('', array_column(self::cases(), 'value'));
    }

    // Naam van het Tabler-icoon (secondnetwork/blade-tabler-icons)
    public function icon(): string
    {
        return match ($this) {
            self::HEART => 'heart-filled',
            self::HEART_OUTLINE => 'heart',
            self::STAR => 'star-filled',
            self::STAR_OUTLINE => 'star',
            self::SMILE => 'mood-smile-filled',
            self::WINK => 'mood-wink-filled',
            self::SAD => 'mood-sad-filled',
            self::SUN => 'sun-filled',
            self::MOON => 'moon-filled',
            self::BOLT => 'bolt-filled',
            self::FLAME => 'flame-filled',
            self::FLOWER => 'flower-filled',
            self::CLOVER => 'clover-filled',
            self::BUTTERFLY => 'butterfly-filled',
            self::PAW => 'paw-filled',
            self::BALLOON => 'balloon-filled',
            self::GIFT => 'gift-filled',
            self::TROPHY => 'trophy-filled',
            self::CROWN => 'crown-filled',
            self::CHECK => 'check',
        };
    }
}
